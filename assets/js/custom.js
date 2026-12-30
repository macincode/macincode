// Function to set a cookie
function setCookie(name, value, days) {
    var expires = "";
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + value + expires + "; path=/";
}

// Function to get the value of a cookie
function getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

// Check if the page view cookie exists
var pageViews = getCookie("pageViews");
if (pageViews) {
    pageViews = parseInt(pageViews) + 1; // Increment the page view count
} else {
    pageViews = 1; // Set the page view count to 1 if cookie doesn't exist
}

// Set the updated page view count in the cookie
setCookie("pageViews", pageViews, 365); // Cookie expires in 365 days

// Display the page view count
console.log("Page views: " + pageViews);

// Check if the page view count exists in local storage
var pageViews = localStorage.getItem("pageViews");
if (pageViews) {
    pageViews = parseInt(pageViews) + 1; // Increment the page view count
} else {
    pageViews = 1; // Set the page view count to 1 if not found in local storage
}

// Set the updated page view count in local storage
localStorage.setItem("pageViews", pageViews);

// Display the page view count
console.log("Page views: " + pageViews);

document.getElementById("pageViews").textContent = pageViews;