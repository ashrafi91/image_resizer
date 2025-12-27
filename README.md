# Image Resize & PDF Generator

A PHP-based image uploader that resizes incoming images, lays them out in a branded PDF using FPDF, and returns direct download links through an AJAX workflow. The project ships with two layout presets (standard and compact) so you can choose how images are arranged on the generated page.

## Features
- Drag-and-drop image picker powered by a lightweight jQuery plugin.
- AJAX upload flow with real-time progress indication and per-image descriptions.
- Two server processors (`upload.php`, `upload2.php`) that resize images with Imagick and render printable PDFs via FPDF.
- Automatic clean-up of previous `uploads/` images and `PDF/` exports before each new batch.
- Simple serial number tagging that is rendered in the PDF header for auditing.

## Project Structure
```
image_resize/
├── index.php           # Default UI bound to upload.php layout
├── version2.php        # Alternate UI bound to upload2.php layout
├── upload.php          # 3-per-page image layout in PDF
├── upload2.php         # 6-per-page grid layout in PDF
├── css/                # Global styling + image uploader styles
├── js/                 # Front-end upload logic (image-uploader.js, upload.js)
├── images/             # Branding assets (logo)
├── uploads/            # Temporary image storage (auto-cleared)
├── PDF/                # Generated PDF output (auto-cleared)
└── fpdf185/            # Bundled FPDF library and docs
```

## Requirements
- PHP 8.0+ with `ext-imagick` enabled.
- Composer is **not** required; dependencies are vendored (FPDF) or bundled as static assets.
- Web server capable of routing PHP scripts (Apache, Nginx with PHP-FPM, or the built-in PHP server for local testing).

### Installing Imagick on macOS
1. Install ImageMagick: `brew install imagemagick`
2. Install the PHP extension: `pecl install imagick`
3. Enable the extension in your `php.ini`: add `extension=imagick`
4. Restart your web server (or the PHP built-in server).

## Local Setup
1. Clone or download the repository into your web root.
2. Ensure the `uploads/` and `PDF/` folders are writable by the PHP process.
3. Launch a development server from the project root:
   ```bash
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000/index.php` for the standard layout or `http://localhost:8000/version2.php` for the compact layout.

## Usage Walkthrough
1. Open the desired uploader page.
2. Enter the serial number for this batch (displayed in the PDF header).
3. Click the upload drop zone, pick one or more images, and optionally edit the auto-generated description fields.
4. Press **Submit and display data**.
5. Watch the progress bar while files are uploaded via AJAX.
6. Once complete, a link to the generated PDF (and any failed files) appears under **Uploaded file links will appear here**.

### Sample Response
Successful uploads return JSON to the front-end, which then renders user-facing links:
```json
{
  "succeeded": [
    {
      "name": "PDF/ABC123_1703559620.pdf",
      "file": "image_resize/PDF/ABC123_1703559620.pdf"
    }
  ],
  "failed": []
}
```

## Layout Presets
### Standard Layout (`index.php` → `upload.php`)
- Resizes each image to a max of 480×316.8 px (maintaining aspect ratio).
- Places up to three images per page in stacked frames.
- Fits multiline descriptions inside a two-inch column to the right of each image using a custom `PDF_TextBox::drawTextBox()` helper.

### Compact Layout (`version2.php` → `upload2.php`)
- Resizes images to 324×120 px for a denser arrangement.
- Places up to six images per page in a two-column grid.
- Draws a narrow caption box under each frame, centered and vertically aligned.

Both processors share the same workflow:
1. Clear previous contents of `uploads/` and `PDF/` (note: the current glob pattern expects files directly in those folders).
2. Iterate uploaded images, normalise their extensions, and generate hashed filenames.
3. Resize with Imagick and overwrite the temporary file.
4. Draw frames, images, and description text on the PDF canvas.
5. Save the PDF to `PDF/<serial>_<timestamp>.pdf` and return download metadata to the browser.

## Front-end Flow (`js/upload.js`)
- Submits files via `XMLHttpRequest` to avoid blocking the page.
- Streams progress events to a progress bar and percentage label.
- Builds `FormData` that aligns images with their description fields and appends the serial number.
- Accepts `finished` and `error` callbacks supplied by `index.php` / `version2.php`.

`js/image-uploader.js` is a third-party component that renders the drag-and-drop file picker and populates hidden `<input type="file">` controls plus description textareas (`.desc`).

## Extending or Customising
- **Change page layout**: Edit the coordinates in `upload.php` or `upload2.php` where `Rect`, `Image`, and `drawTextBox` are invoked.
- **Add validation**: Introduce MIME type checks or file size limits before moving uploads.
- **Persist uploads**: Remove the pre-upload clean-up block if you need to archive all files.
- **Multiple PDF templates**: Duplicate one of the processors and point a new front-end form at it.

## Security Considerations
- Ensure the upload directory is not web-accessible or restrict direct access (current code saves inside the web root for convenience).
- Sanitise serial number input if you expose the app publicly; it is currently written directly into the PDF header.
- The pre-upload deletion uses `glob('./uploads/')`, which only matches the directory, not files. Replace with `glob('./uploads/*')` and `glob('./PDF/*')` if you rely on clean-up.

## Troubleshooting
- **White page / missing PDF**: Verify Imagick is installed and enabled. Without it, images are not resized or written.
- **Broken fonts**: Times font metrics are provided by FPDF; ensure the bundled `fpdf185/font` directory remains intact.
- **Huge PDFs**: Adjust the `resizeImage` parameters or change the compression settings in Imagick before calling `writeImage()`.

## License
This project bundles FPDF under its original license in `fpdf185/license.txt`. Confirm compatibility with your distribution model before shipping.
