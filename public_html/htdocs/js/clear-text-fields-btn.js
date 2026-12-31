// Function for "X" button used to clear text fields
document.addEventListener("click", (event) => {
	if (!event.target.closest(".clear-field-btn")) {
		return;
	}
	const inputFieldToClear = event.target.closest(".clear-field-btn").previousElementSibling;
	inputFieldToClear.value = "";
});
