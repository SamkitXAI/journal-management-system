import os

root_dir = r"C:\xampp\htdocs\publication-house\public\assets\uploads\journals\amit\12\1"

# List all files and folders (non-recursive) with full paths
for entry in os.listdir(root_dir):
    full_path = os.path.join(root_dir, entry)
    print(full_path)
