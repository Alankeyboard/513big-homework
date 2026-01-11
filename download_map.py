import urllib.request

url = "https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/Australia_map_blank.svg/1200px-Australia_map_blank.svg.png"
file_path = "australia-map.png"

print("Downloading map...")
try:
    urllib.request.urlretrieve(url, file_path)
    print(f"Map downloaded successfully: {file_path}")
except Exception as e:
    print(f"Failed to download map: {e}")
