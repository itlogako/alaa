function saveDraft() {
    // Collect form data using FormData API
    const formData = new FormData(document.querySelector('#requisition-form'));

    // Add a 'Draft' status to the form data
    formData.append('status', 'Draft');

    // Send the data to the backend using Fetch API
    fetch('save_draft.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // Successfully saved
        } else {
            alert(data.message); // Failed to save
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("An error occurred while saving the draft.");
    });
}