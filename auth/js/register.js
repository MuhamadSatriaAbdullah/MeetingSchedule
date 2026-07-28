const sendBtn = document.getElementById("sendVerification");
let countdown;
let timeLeft = 30;

function startCountdown() {

    sendBtn.disabled = true;
    timeLeft = 30;
    sendBtn.textContent = `${timeLeft}s`;
    countdown = setInterval(() => {
        timeLeft--;
        sendBtn.textContent = `${timeLeft}s`;
        if (timeLeft <= 0) {
            clearInterval(countdown);
            sendBtn.disabled = false;
            sendBtn.textContent = "Resend";
        }
    }, 1000);

}

const email = document.getElementById("email").value.trim();
sendBtn.addEventListener("click", function(){
    const email = document.getElementById("email").value;
    if(email===""){
        alert("Please enter your email first.");
        return;
    };

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return;
    }
    sendBtn.disabled = true;
    fetch("send-verification.php",{
        method:"POST", headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"email="+encodeURIComponent(email)
    })
    .then(res=>res.text()).then(data=>{
        if (data === "success") {
            alert("If the email address is valid and can receive mail, a verification code should arrive within a few minutes. Please check your inbox and spam folder.");
            startCountdown();
        }
        else{
            sendBtn.disabled = false;
            alert(data);
        }
    }).catch(() => {
        sendBtn.disabled = false;
        alert("Unable to send verification email.");
    });
});