console.log("JS Loaded");

// Confirm before delete
function confirmDelete() {
    return confirm("Are you sure you want to delete this task?");
}

// Auto hide success alert
setTimeout(() => {
    let alert = document.getElementById('successAlert');
    if (alert) {
        alert.classList.remove('show');
        alert.classList.add('fade');
    }
}, 3000);