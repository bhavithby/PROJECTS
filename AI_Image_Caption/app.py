# Updated app.py - Fixed for CPU-only (No CUDA Error) + Faster Captioning
# This version avoids GPU attempts and uses optimizations for CPU speed.

from flask import Flask, render_template, request, jsonify
from PIL import Image
import torch
from transformers import BlipProcessor, BlipForConditionalGeneration
import io
import os

app = Flask(__name__, template_folder='templates')

# Force CPU (safe for your setup)
device = "cpu"
print(f"Using device: {device} (CUDA not available)")

# Load model from local cache (offline)
cache_dir = "./blip_cache"
print("Loading BLIP-large model (CPU mode)... This may take 10-20 seconds.")
processor = BlipProcessor.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir,
    local_files_only=True
)
model = BlipForConditionalGeneration.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir,
    local_files_only=True
)
model.to(device)  # Safe on CPU
print("Model loaded successfully!")

# Optimized caption function for CPU
def generate_caption(image):
    # Resize image to speed up processing (biggest CPU win!)
    image = image.convert("RGB")
    image.thumbnail((512, 512))  # Reduces processing time by ~50-70%
    
    inputs = processor(images=image, return_tensors="pt")  # No .to(device) needed on CPU
    
    with torch.no_grad():
        outputs = model.generate(
            **inputs,
            max_length=30,       # Shorter = faster
            num_beams=3,         # Good quality, faster than 5
            early_stopping=True,
            repetition_penalty=1.2  # Avoids repetition
        )
    
    caption = processor.decode(outputs[0], skip_special_tokens=True)
    return caption.capitalize()  # Nice touch: start with capital

@app.route('/')
def index():
    return render_template('index.html')

@app.route('/caption', methods=['POST'])
def caption():
    if 'image' not in request.files:
        return jsonify({'error': 'No image uploaded'}), 400
    
    file = request.files['image']
    if file.filename == '':
        return jsonify({'error': 'No image selected'}), 400
    
    try:
        image = Image.open(io.BytesIO(file.read()))
        caption_text = generate_caption(image)
        return jsonify({'caption': caption_text})
    except Exception as e:
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    print("Starting Flask server... Open http://127.0.0.1:5000")
    app.run(debug=True, port=5000)