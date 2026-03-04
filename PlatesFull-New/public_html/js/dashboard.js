function openTab(event, tabId) {
    // Get all elements with class "tab-content" and hide them
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.remove('active'));

    // Get all elements with class "tab-button" and remove the class "active"
    const buttons = document.querySelectorAll('.tab-button');
    buttons.forEach(button => button.classList.remove('active'));

    // Show the current tab content and add an "active" class to the button that opened the tab
    document.getElementById(tabId).classList.add('active');
    event.currentTarget.classList.add('active');
}

// Set the default tab to be open
document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('.tab-button').click();
});