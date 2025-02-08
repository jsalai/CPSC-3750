var names = []; // Store entered names

function SortNames() {
    let inputField = document.theform.newname;
    let name = inputField.value.trim(); 

    if (name) {
        names.push(name.toUpperCase()); // Convert to uppercase
        names.sort(); // Sort alphabetically

        // Format names as a numbered list
        let formattedNames = names.map((n, i) => `${i + 1}. ${n}`).join("\n");
        document.theform.sorted.value = formattedNames; // Display in textarea

        inputField.value = ""; // Clear input field
    }
}

// Enable sorting when Enter key is pressed
document.addEventListener("DOMContentLoaded", function () {
    let inputField = document.theform.newname;
    inputField.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault(); // Prevent form submission
            SortNames(); // Call function
        }
    });
});
