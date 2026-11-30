
let photos = [];

let currentIndex = 0;

const slideImage = document.getElementById("slideImage");
const emptyMessage = document.getElementById("emptyMessage");
const photoDetails = document.getElementById("photoDetails");
const photoCounter = document.getElementById("photoCounter");

// Display the current photo
function showPhoto() {

    if (photos.length === 0) {

        slideImage.style.display = "none";

        emptyMessage.style.display = "block";

        photoDetails.textContent = "";

        photoCounter.textContent = "0 / 0";

        return;
    }

    emptyMessage.style.display = "none";

    slideImage.style.display = "block";

    const photo = photos[currentIndex];

    slideImage.src = photo.url;

    slideImage.alt = "Photo uploaded by " + photo.name;

    photoDetails.textContent = "Shared by " + photo.name;

    photoCounter.textContent =
        (currentIndex + 1) + " / " + photos.length;
}

// Next photo
function nextPhoto() {

    if (photos.length === 0) return;

    currentIndex = (currentIndex + 1) % photos.length;

    showPhoto();
}

// Previous photo
function previousPhoto() {

    if (photos.length === 0) return;

    currentIndex =
        (currentIndex - 1 + photos.length) % photos.length;

    showPhoto();
}

// Load photos from SQLite through PHP
async function loadPhotos() {

    try {

        const response = await fetch(
            "photos.php?t=" + Date.now(),
            { cache: "no-store" }
        );

        if (!response.ok) {
            throw new Error("Unable to load photos");
        }

        const newPhotos = await response.json();

        if (!Array.isArray(newPhotos)) {
            throw new Error("Invalid photo response");
        }

        // Remember the currently displayed photo
        const currentPhoto = photos[currentIndex];

        photos = newPhotos;

        if (photos.length > 0) {

            const oldIndex = currentPhoto
                ? photos.findIndex(p => p.id == currentPhoto.id)
                : -1;

            currentIndex = oldIndex >= 0 ? oldIndex : 0;

        } else {

            currentIndex = 0;

        }

        showPhoto();

    } catch (error) {

        console.error("Slideshow error:", error);

        if (photos.length === 0) {
            emptyMessage.textContent =
                "Unable to load photos. Please check your connection.";
        }

    }
}

// Fullscreen mode
function toggleFullscreen() {

    if (!document.fullscreenElement) {

        document.documentElement.requestFullscreen();

    } else {

        document.exitFullscreen();

    }
}

// Automatically change photos every 5 seconds
setInterval(nextPhoto, 5000);

// Check for newly uploaded photos every 5 seconds
loadPhotos();

setInterval(loadPhotos, 5000);
