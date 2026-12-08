// Editor page: webcam, sticker choice, capture and upload.
// Written in old JavaScript (var, function) to work on Firefox 41 and Chrome 46.
(function () {
    'use strict';

    var form = document.getElementById('editor-form');
    var camera = document.getElementById('camera');
    var video = document.getElementById('webcam');
    var stickerPreviews = document.querySelectorAll('.sticker-preview');
    var canvas = document.getElementById('canvas');
    var photoData = document.getElementById('photo_data');
    var captureButton = document.getElementById('capture');
    var uploadButton = document.getElementById('upload');
    var fileInput = document.getElementById('photo_file');
    var webcamError = document.getElementById('webcam-error');
    var hint = document.getElementById('hint');
    var stickers = document.querySelectorAll('input[name="stickers[]"]');

    var MAX_FILE_SIZE = 5 * 1024 * 1024;
    var webcamReady = false;

    // True if the sticker with this name is checked.
    function isChosen(name) {
        for (var i = 0; i < stickers.length; i++) {
            if (stickers[i].checked && stickers[i].value === name) {
                return true;
            }
        }
        return false;
    }

    // True if at least one sticker is checked.
    function stickerChosen() {
        for (var i = 0; i < stickers.length; i++) {
            if (stickers[i].checked) {
                return true;
            }
        }
        return false;
    }

    // Show the chosen stickers on top of the webcam.
    function updateStickerPreview() {
        for (var i = 0; i < stickerPreviews.length; i++) {
            stickerPreviews[i].hidden = !isChosen(stickerPreviews[i].getAttribute('data-sticker'));
        }
    }

    // A sticker was checked or unchecked: update the preview and the buttons.
    function onStickerChange() {
        updateStickerPreview();
        updateButtons();
    }

    // The webcam needs at least one sticker. An upload can have none.
    function updateButtons() {
        var hasSticker = stickerChosen();
        captureButton.disabled = !(hasSticker && webcamReady);
        uploadButton.disabled = fileInput.files.length === 0;
        hint.hidden = hasSticker || !webcamReady;
    }

    // No webcam: hide the camera and show a message.
    function showWebcamError() {
        camera.hidden = true;
        captureButton.hidden = true;
        webcamError.hidden = false;
    }

    // Asks the browser for the webcam and shows it in the video. Works with old browsers too.
    function startWebcam() {
        var constraints = { video: true, audio: false };

        // Puts the webcam stream in the video tag.
        function onStream(stream) {
            if ('srcObject' in video) {
                video.srcObject = stream;
            } else {
                video.src = window.URL.createObjectURL(stream);
            }
            video.onloadedmetadata = function () {
                webcamReady = true;
                updateButtons();
            };
        }

        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia(constraints).then(onStream, showWebcamError);
            return;
        }
        // Old browsers (Chrome 46).
        var legacy = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia;
        if (legacy) {
            legacy.call(navigator, constraints, onStream, showWebcamError);
        } else {
            showWebcamError();
        }
    }

    for (var i = 0; i < stickers.length; i++) {
        stickers[i].addEventListener('change', onStickerChange);
    }

    fileInput.addEventListener('change', function () {
        if (fileInput.files.length > 0 && fileInput.files[0].size > MAX_FILE_SIZE) {
            alert('The file is too big (max 5 MB).');
            fileInput.value = '';
        }
        updateButtons();
    });

    // Copy the video frame into the canvas, like the user sees it:
    // cut the middle to fit 4:3, and flip it like a mirror.
    function drawMirroredFrame() {
        var context = canvas.getContext('2d');
        var scale = Math.max(canvas.width / video.videoWidth, canvas.height / video.videoHeight);
        var cropWidth = canvas.width / scale;
        var cropHeight = canvas.height / scale;
        var cropX = (video.videoWidth - cropWidth) / 2;
        var cropY = (video.videoHeight - cropHeight) / 2;

        context.save();
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, cropX, cropY, cropWidth, cropHeight, 0, 0, canvas.width, canvas.height);
        context.restore();
    }

    // Take the picture, then send the form.
    captureButton.addEventListener('click', function () {
        if (!stickerChosen() || !webcamReady) {
            return;
        }
        drawMirroredFrame();
        photoData.value = canvas.toDataURL('image/jpeg', 0.9);
        fileInput.value = '';
        captureButton.disabled = true;
        form.submit();
    });

    // Upload: block a second click while the file is sent.
    form.addEventListener('submit', function (event) {
        if (photoData.value === '' && fileInput.files.length === 0) {
            event.preventDefault();
            return;
        }
        uploadButton.disabled = true;
    });

    updateStickerPreview();
    updateButtons();
    startWebcam();
})();
