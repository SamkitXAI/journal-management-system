<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EPUB Fulltext View</title>
  <style>
    body {
      font-family: sans-serif;
      margin: 2rem auto;
      max-width: 900px;
    }
    .epub-section {
      margin-bottom: 3rem;
      border-bottom: 1px solid #ccc;
      padding-bottom: 2rem;
    }
    img {
      max-width: 100%;
      height: auto;
    }
  </style>
</head>
<body>

<h2>EPUB Fulltext View</h2>
<div id="content"></div>

{{-- <script src="https://unpkg.com/epubjs/dist/epub.min.js"></script> --}}
<script src="{{ asset('assets/js/epub.min.js') }}"></script>
<script>
  const container = document.getElementById("content");

  const opfUrl = "{{ asset('assets/uploads/journals/amit/Risk_Prediction_of_Bladder_Carcinomas_in_Atypical/OEBPS/content.opf') }}";
  const baseAssetPath = "{{ asset('assets/uploads/journals/amit/Risk_Prediction_of_Bladder_Carcinomas_in_Atypical/OEBPS') }}";

  const book = ePub(opfUrl);

  book.ready.then(() => {
    // ✅ Force images to load from correct base folder
    book.resources.replacements = function (url) {
      // Fix relative paths to full URL
      if (!url.startsWith('http')) {
        return `${baseAssetPath}/${url}`;
      }
      return url;
    };

    const spine = book.spine.spineItems;

    const renderSection = async (spineItem) => {
    
      await spineItem.load(book.load.bind(book));
      const html = spineItem.document?.body?.innerHTML;

      if (html) {
        const section = document.createElement("div");
        section.className = "epub-section";
        section.innerHTML = html;

        // ✅ Patch <img src="..."> to use full path manually
        section.querySelectorAll('img').forEach(img => {
          const originalSrc = img.getAttribute('src');
          if (originalSrc && !originalSrc.startsWith('http')) {
            img.src = `${baseAssetPath}/${originalSrc}`;
          }
        });

        container.appendChild(section);
      }

      spineItem.unload();
    };

    // Render all sections one by one
    spine.reduce((promise, item) => {
      return promise.then(() => renderSection(item));
    }, Promise.resolve());

  }).catch(err => {
    console.error("❌ Error loading book:", err);
  });
</script>

</body>
</html>
