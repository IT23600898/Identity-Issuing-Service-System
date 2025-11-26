document.addEventListener("DOMContentLoaded", function() {
    const infoText = document.getElementById("info");
    const identityBtn = document.getElementById("identity");
    const heroElement = document.querySelector(".hero");

    document.getElementById("hero-button-1").addEventListener("click", function() {
        heroElement.style.backgroundImage = "url('content/images/herobg.jpg')";
        infoText.innerText = "The National Identity Card (NIC) is a vital document that serves as proof of identity for citizens. Apply for your NIC through our secure and efficient service.";
        identityBtn.innerText = "Apply For NIC";
        identityBtn.onclick = function() {
            window.location.href = "apply.php?type=nic";
        };
    });

    document.getElementById("hero-button-2").addEventListener("click", function() {
        heroElement.style.backgroundImage = "url('content/images/drivingLicense.jpg')";
        infoText.innerText = "The Driving License is essential for legally operating a vehicle. Apply for your Driving License through our hassle-free service.";
        identityBtn.innerText = "Apply For Driving License";
        identityBtn.onclick = function() {
            window.location.href = "apply.php?type=driving_license";
        };
    });

    document.getElementById("hero-button-3").addEventListener("click", function() {
        heroElement.style.backgroundImage = "url('content/images/passport.jpg')";
        infoText.innerText = "The Passport allows you to travel internationally. Apply for your Passport through our quick and reliable service.";
        identityBtn.innerText = "Apply For Passport";
        identityBtn.onclick = function() {
            window.location.href = "apply.php?type=passport";
        };
    });
});
