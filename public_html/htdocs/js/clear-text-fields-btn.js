// Function for "X" button used to clear text fields
document.addEventListener("click", (event) => {
	const clearButton = event.target.closest(".clear-field-btn");
	if (!clearButton) {
		return;
	}
	const inputFieldToClear = clearButton.previousElementSibling;
	if (!inputFieldToClear) {
		return;
	}
	inputFieldToClear.value = "";
	inputFieldToClear.focus();
});
