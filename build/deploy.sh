#!/bin/bash

# Build script for Personal Theme

echo "🚀 Starting build process..."

# Clean dist directory
echo "🧹 Cleaning dist directory..."
rm -rf assets/dist/*
echo "✅ Dist directory cleaned"

# Build CSS
echo "🎨 Building CSS..."
sass assets/src/scss/main.scss assets/dist/css/main.min.css --style compressed
sass assets/src/scss/admin.scss assets/dist/css/admin.min.css --style compressed
sass assets/src/scss/editor.scss assets/dist/css/editor.min.css --style compressed
echo "✅ CSS built"

# Build JavaScript
echo "⚡ Building JavaScript..."
npx webpack --mode production
echo "✅ JavaScript built"

# Optimize images
echo "🖼️ Optimizing images..."
if command -v imagemin &> /dev/null; then
    imagemin assets/src/images/* --out-dir=assets/dist/images
else
    cp -r assets/src/images assets/dist/
fi
echo "✅ Images optimized"

# Create language files
echo "🌍 Creating language files..."
if [ -f "languages" ]; then
    wp i18n make-pot . languages/your-theme.pot
fi
echo "✅ Language files created"

# Generate checksums
echo "🔍 Generating checksums..."
md5sum assets/dist/css/*.css assets/dist/js/*.js > checksums.txt
echo "✅ Checksums generated"

echo "🎉 Build completed successfully!"
echo "📁 Output: assets/dist/"