document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".skill-fill").forEach(bar => {
        bar.style.setProperty("--width", bar.style.width);
        bar.textContent = bar.getAttribute("data-percent");
    });
});

function sendEmail() {
    let subject = document.getElementById('subject').value;
    let message = document.getElementById('message').value;
    let recipientEmail = "youremail@example.com";

    if (subject && message) {
        window.location.href = `mailto:${recipientEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(message)}`;
    } else {
        alert("Mohon isi semua kolom terlebih dahulu.");
    }
}
