function capcheck() {
    var googleResponse = document.getElementById('g-recaptcha-response').value;
    if(!googleResponse || googleResponse == '' || empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
        return false;
    } 
    else if(googleResponse != '' || !empty(googleResponse)) {   
         document.getElementById('errMsg').innerHTML = '';
         return true;
    }
}