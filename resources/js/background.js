// background.js

// Function to change the background image of the container
function changeBackground(imageUrl) {
    const container = document.getElementById('container');
    container.style.backgroundImage = `url('${imageUrl}')`; // Set the new background image
    console.log("Changing background to:", imageUrl); // Debugging output
}
