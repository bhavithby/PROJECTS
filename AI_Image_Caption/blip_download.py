import torch
from transformers import BlipProcessor, BlipForConditionalGeneration
import os

# Custom cache dir (creates folder if missing)
cache_dir = "./blip_cache"
os.makedirs(cache_dir, exist_ok=True)

print("Downloading BLIP-large model... (First run: ~5-10 mins, 1.2GB)")
processor = BlipProcessor.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir
)
model = BlipForConditionalGeneration.from_pretrained(
    "Salesforce/blip-image-captioning-large",
    cache_dir=cache_dir
)

print("Download complete! Files in:", cache_dir)
print("Contents:", os.listdir(cache_dir))  # Lists subfolders like 'models--Salesforce--blip-image-captioning-large'
print("Model ready for offline captioning. Test in next script!")