# Pet Background Video Setup

To add a looping pet video background to your hero section:

## Option 1: Use a Video File
1. Download a pet video (MP4 format recommended)
2. Save it as `pets-bg.mp4` in the `assets/videos/` folder
3. Update the hero section in `index.php` to use video:

```html
<!-- Video Background -->
<div class="hero-video">
    <video autoplay muted loop playsinline>
        <source src="assets/videos/pets-bg.mp4" type="video/mp4">
        <!-- Fallback for browsers that don't support video -->
    </video>
</div>
```

4. Update the CSS to use video instead of images:

```css
.hero-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -2;
}

.hero-video video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
```

## Option 2: Current Implementation
The current setup uses a slideshow of high-quality pet images that automatically transition every 5 seconds, creating a dynamic background effect.

## Video Sources
- Free pet videos: Pixabay, Pexels, Unsplash (video section)
- Recommended length: 10-30 seconds for seamless looping
- Recommended resolution: 1920x1080 or higher
- File size: Keep under 10MB for web performance
