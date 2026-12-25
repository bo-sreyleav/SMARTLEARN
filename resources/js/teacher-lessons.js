
document.addEventListener("DOMContentLoaded", function () {

    // Support both Add Lesson and Edit Lesson pages.
    const videoInput = document.getElementById("video_url");

    if (!videoInput) return;

    const isEditPage = document.getElementById("edit-video-preview") !== null;

    const videoPreview = document.getElementById(
        isEditPage ? "edit-video-preview" : "video-preview"
    );

    const videoPlaceholder = document.getElementById(
        isEditPage ? "edit-video-placeholder" : "video-placeholder"
    );

    const videoFrame = document.getElementById(
        isEditPage ? "edit-video-frame" : "video-frame"
    );

    const videoError = document.getElementById(
        isEditPage ? "edit-video-error" : "video-error"
    );

    const saveButton = document.getElementById("save-lesson-button");

    function getYouTubeVideoId(url) {
        try {
            const parsedUrl = new URL(url);
            let videoId = null;

            if (
                parsedUrl.hostname === "youtube.com" ||
                parsedUrl.hostname === "www.youtube.com"
            ) {
                videoId = parsedUrl.searchParams.get("v");

                if (!videoId && parsedUrl.pathname.startsWith("/embed/")) {
                    videoId = parsedUrl.pathname.split("/")[2];
                }
            } else if (parsedUrl.hostname === "youtu.be") {
                videoId = parsedUrl.pathname.substring(1).split("/")[0];
            } else if (
                parsedUrl.hostname === "youtube-nocookie.com" ||
                parsedUrl.hostname === "www.youtube-nocookie.com"
            ) {
                const parts = parsedUrl.pathname.split("/").filter(Boolean);

                if (parts[0] === "embed") {
                    videoId = parts[1];
                }
            }

            return videoId && /^[a-zA-Z0-9_-]{11}$/.test(videoId)
                ? videoId
                : null;

        } catch (error) {
            return null;
        }
    }

    function updateVideoPreview() {
        const url = videoInput.value.trim();

        videoFrame.src = "";
        videoPreview.style.display = "none";
        videoPlaceholder.style.display = "block";
        videoError.style.display = "none";

        if (!url) return;

        const videoId = getYouTubeVideoId(url);

        if (videoId) {
            videoFrame.src = "https://www.youtube.com/embed/" + videoId;
            videoPlaceholder.style.display = "none";
            videoPreview.style.display = "block";
        } else {
            videoError.style.display = "block";
        }
    }

    videoInput.addEventListener("input", updateVideoPreview);

    // Save button is temporary on Add Lesson page only.
    if (saveButton) {
        saveButton.addEventListener("click", function (event) {
            event.preventDefault();

            alert("Lesson saving will be available when the backend is connected.");

            return false;
        });
    }

});
