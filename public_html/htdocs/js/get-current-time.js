// Get the user's current time based on their timezone
// Change the dashboard's welcome message depending on the time of day

let welcomeMessage = "Welcome";

function getCurrentTime() {
	const userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;

	const currentTime = new Intl.DateTimeFormat("en-US", {
		timeZone: userTimeZone,
		hour: "numeric",
		minute: "numeric",
		hour12: false, // Military time is easier to compare
		hourCycle: "h23",
	}).format(new Date());

	// Remove ":" from time for comparison...
	const currentMilitaryTime = Number(currentTime.split(":").join(""));

	if (currentMilitaryTime <= 1159) {
		welcomeMessage = "Good morning";
	} else if (currentMilitaryTime <= 1659) {
		welcomeMessage = "Good afternoon";
	} else {
		welcomeMessage = "Good evening";
	}

	document.getElementById("current-time").textContent = welcomeMessage;
}

getCurrentTime();
