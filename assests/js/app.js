


submitBtm = document.querySelector('.submitBtm');
submitBtm.addEventListener('click', function(event) {
    alert('Form submitted successfully!');
});



// Function to update the footer time dynamically

function updateTime() {
    const timeElement = document.getElementById('currentTime');
    const now = new Date();

    // Formatting the date and time string
    const options = { 
        year: 'numeric', 
        month: 'numeric', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    };
    
    timeElement.textContent = now.toLocaleString(undefined, options);
}

// Update time every second
setInterval(updateTime, 1000);

// Initial call
updateTime();