<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8" />
	<title>Multiple File Uploader</title>
	<link rel="stylesheet" href="css/global.css">
    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link type="text/css" rel="stylesheet" href="css/image-uploader.css">
</head>
<body>
    <img src="images/logo.jpg">
	<form action="upload2.php" method="POST" enctype="multipart/form-data" id="upload" class="upload">
        
        <div class="input-field">
            <div class="input-text-container">
                <label for="slno">Serial number</label>
                <input type="text" name="slno" id="slno">
            </div>
        </div>
        <div class="input-images"></div>

		<div class="bar">
			<span class="bar-fill" id="pb"><span class="bar-fill-text" id="pt"></span></span>
		</div>
        <button type="submit" id="submit" name="submit">Submit and display data</button>
		<div id="uploads" class="uploads">
			Uploaded file links will appear here.
		</div>
        
	</form>
    <script
			  src="https://code.jquery.com/jquery-3.7.0.min.js"
			  integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
			  crossorigin="anonymous"></script>
        <script type="text/javascript" src="js/image-uploader.js"></script>
		<script src="js/upload.js"></script>
		<script>
        $('.input-images').imageUploader();
		document.getElementById('submit').addEventListener('click', function(e){
			e.preventDefault();

			var f = document.getElementById('file'),
				pb = document.getElementById('pb'),
				pt = document.getElementById('pt'),
                slno = document.getElementById('slno').value,
                descriptions = document.getElementsByClassName('desc');
			app.uploader({
				files: f,
				progressBar: pb,
				progressText: pt,
                descriptions: descriptions,
                serial: slno,
				processor: 'upload2.php',

				finished: function(data){
					var uploads = document.getElementById('uploads'),
						succeeded = document.createElement('div'),
						failed = document.createElement('div'),

						anchor,
						span,
						x;

					if(data.failed.length){
						failed.innerHTML = '<p>Unfortunately, the following files failed to upload:</p>'
					}

					uploads.innerText = '';

					for(x = 0; x < data.succeeded.length; x = x + 1){
						anchor = document.createElement('a');
						anchor.href = '/' + data.succeeded[x].file;
						anchor.innerText = data.succeeded[x].name;
						anchor.target = '_blank';

						succeeded.appendChild(anchor);
					}

					for(x = 0; x < data.failed.length; x = x + 1){
						span = document.createElement('span');
						span.innerText = data.failed[x].name;

						failed.appendChild(span);
					}

					uploads.appendChild(succeeded);
					uploads.appendChild(failed);
				},

				error: function(){
					console.log('Not working.');
				}
			});			
		});
		
	</script>
</body>
</html>