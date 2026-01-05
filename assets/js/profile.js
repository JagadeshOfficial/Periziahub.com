function editProfile() {
    // Enable form fields
    document.querySelectorAll('#personalForm input, #personalForm select, #personalForm textarea').forEach(function (element) {
        element.removeAttribute('readonly');
    });

    // Show Save button and hide Edit button
    document.getElementById('editBtn').style.display = 'none';
    document.getElementById('saveBtn').style.display = 'inline-block';
}
