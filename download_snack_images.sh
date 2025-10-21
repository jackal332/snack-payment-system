#!/bin/bash

# Create images directory
mkdir -p public/images/snacks

# Download placeholder images for each snack (using placeholder service)
curl -s -o public/images/snacks/mandazi.jpg "https://via.placeholder.com/300x200/4CAF50/white?text=Mandazi"
curl -s -o public/images/snacks/cakes.jpg "https://via.placeholder.com/300x200/FF9800/white?text=Cakes"
curl -s -o public/images/snacks/kahawa.jpg "https://via.placeholder.com/300x200/795548/white?text=Kahawa"
curl -s -o public/images/snacks/smokie.jpg "https://via.placeholder.com/300x200/F44336/white?text=Smokie"
curl -s -o public/images/snacks/nduma.jpg "https://via.placeholder.com/300x200/8BC34A/white?text=Nduma"
curl -s -o public/images/snacks/eggs.jpg "https://via.placeholder.com/300x200/FFEB3B/black?text=Eggs"

echo "Placeholder images downloaded to public/images/snacks/"
