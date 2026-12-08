# blip_test.py - Simple Testing Script for Your Downloaded BLIP-Large Model
# Run this after blip_download.py finishes successfully.
# It will load the model offline and generate captions for:
# 1. A sample online image (two cats on a couch)
# 2. Any local image you place in the project folder

import torch
from transformers import BlipProcessor, BlipForConditionalGeneration
from PIL import Image
import requests
from io import BytesIO
import os

# Path to your cached model
cache_dir = "./blip_cache"

print("Loading BLIP-large model from local cache (offline)...")
processor = BlipProcessor.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir,
    local_files_only=True  # Forces offline loading
)
model = BlipForConditionalGeneration.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir,
    local_files_only=True
)
print("Model loaded successfully!")

# Caption generation function
def generate_caption(image):
    inputs = processor(images=image, return_tensors="pt")
    with torch.no_grad():
        outputs = model.generate(
            **inputs,
            max_length=50,
            num_beams=5,
            early_stopping=True
        )
    caption = processor.decode(outputs[0], skip_special_tokens=True)
    return caption

# Test 1: Sample image from the web (classic two cats)
print("\nTesting with sample online image...")
url = "http://images.cocodataset.org/val2017/000000039769.jpg"
image = Image.open(BytesIO(requests.get(url).content))
caption = generate_caption(image)
print("Generated Caption:", caption)
# Expected: something like "there are two remote controls on a couch with two cats laying on it"

# Test 2: Local image (place your own photo in the project folder)
print("\nTesting with local image (if available)...")
local_image_path = "test_image.jpg"  # Change this to your image filename (e.g., my_photo.png)
if os.path.exists(local_image_path):
    local_image = Image.open(local_image_path).convert("RGB")
    local_caption = generate_caption(local_image)
    print(f"Caption for {local_image_path}:", local_caption)
else:
    print(f"No local image found at '{local_image_path}'. Place an image there and rename the path above to test!")

print("\nAll tests complete! Your BLIP-large model is working perfectly for image captioning.")