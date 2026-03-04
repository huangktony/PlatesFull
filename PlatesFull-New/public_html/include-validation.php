<script type="text/javascript">
function chefFirstNameErrHide(){
    document.getElementById("chefFirstNameErr").innerHTML = "";
}
function chefLastNameErrHide(){ 
    document.getElementById("chefLastNameErr").innerHTML = "";
}
function chefAddressline1ErrHide(){
    document.getElementById("chefAddressline1Err").innerHTML = ""; 
}
function chefAddressline2ErrHide(){
    document.getElementById("chefAddressline2Err").innerHTML = ""; 
}
function chefCityErrHide(){
    document.getElementById("chefCityErr").innerHTML = ""; 
}
function chefStateErrHide(){
    document.getElementById("chefStateErr").innerHTML = "";
}

 
function chefAltEmailErrHide(){
    document.getElementById("chefAltEmailErr").innerHTML = "";
}
function chefPhoneErrHide(){
    document.getElementById("chefPhoneErr").innerHTML = "";
}
function chefAltPhoneErrHide(){
    document.getElementById("chefAltPhoneErr").innerHTML = "";
}
function chefDOBErrHide(){
    document.getElementById("chefDOBErr").innerHTML = "";
}
function chefNationalityErrHide(){
    document.getElementById("chefNationalityErr").innerHTML = "";
}

function chefPincodeErrHide(){
    document.getElementById("chefPincodeErr").innerHTML = "";
}

function chefLanguagesSpokenErrHide(){
    document.getElementById("chefLanguagesSpokenErr").innerHTML = "";
}
function chefAreasofexpertiseErrHide(){
    document.getElementById("chefAreasofexpertiseErr").innerHTML = "";
}
function chefAboutSummaryErrHide(){
    document.getElementById("chefAboutSummaryErr").innerHTML = "";
}


function chefProofImageErrHide(){
    document.getElementById("chefProofImageErr").innerHTML = "";
}
function chefProofExpiryDateErrHide(){
    document.getElementById("chefProofExpiryDateErr").innerHTML = "";
}

function chefWorkPermitImageErrHide(){
    document.getElementById("chefWorkPermitImageErr").innerHTML = "";
}
function chefWorkPermitExpiryDateErrHide(){
    document.getElementById("chefWorkPermitExpiryDateErr").innerHTML = "";
}
function chefCulinaryDegreeImageErrHide(){
    document.getElementById("chefCulinaryDegreeImageErr").innerHTML = "";
}
function chefAttendedPFTrainingErrHide(){
    document.getElementById("chefAttendedPFTrainingErr").innerHTML = "";
}
function chefCookingExperienceErrHide(){
    document.getElementById("chefCookingExperienceErr").innerHTML = "";
}


function chefPreferredDaysErrHide(){
    document.getElementById("chefPreferredDaysErr").innerHTML = "";
}
function chefPreferredWorkTimeErrHide(){
    document.getElementById("chefPreferredWorkTimeErr").innerHTML = "";
}
function chefHourlyChargesErrHide(){
    document.getElementById("chefHourlyChargesErr").innerHTML = "";
}
function chefDishesSupportedErrHide(){
    document.getElementById("chefDishesSupportedErr").innerHTML = "";
}
function chefProfilePhotoErrHide(){
    document.getElementById("chefProfilePhotoErr").innerHTML = "";
}


function chefCookingVideoErrHide(){
    document.getElementById("chefCookingVideoErr").innerHTML = "";
}
function chefInsuranceProofErrHide(){
    document.getElementById("chefInsuranceProofErr").innerHTML = "";
}
function chefInsuranceProofExpiryDateErrHide(){
    document.getElementById("chefInsuranceProofExpiryDateErr").innerHTML = "";
}
function chefFoodHandlersLicenseImageErrHide(){
    document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "";
}
function chefFoodHandlersLicenseExpiryDateErrHide(){
    document.getElementById("chefFoodHandlersLicenseExpiryDateErr").innerHTML = "";
}
function iagreeErrHide(){
     document.getElementById("iagreeErr").innerHTML = "";
}



function registerValidation() {
   //alert();
    var regName = /^[a-zA-Z .]+$/;
    var chefFirstName = document.getElementById("chefFirstName").value;
    if (chefFirstName == "" || chefFirstName == 0) {
        document.getElementById("chefFirstNameErr").innerHTML = "Please Enter First Name...!";
        document.getElementById("chefFirstName").focus();
        return false; 
    } 
    if(!regName.test(chefFirstName)) {
        document.getElementById("chefFirstNameErr").innerHTML = "Invalid First Name...!";
        document.getElementById("chefFirstName").focus();
        return false; 
    } 
    var chefLastName = document.getElementById("chefLastName").value;
    if (chefLastName == "" || chefLastName == 0) {
        document.getElementById("chefLastNameErr").innerHTML = "Please Enter Last Name...!";
        document.getElementById("chefLastName").focus();
        return false;
    } 
    if(!regName.test(chefLastName)) {
        document.getElementById("chefLastNameErr").innerHTML = "Invalid Last Name...!";
        document.getElementById("chefLastName").focus();
        return false;
    }

    var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    var chefEmail = document.getElementById("chefEmail").value;
    var chefAltEmail = document.getElementById("chefAltEmail").value;
    // if (chefAltEmail == "" || chefAltEmail == 0) {
        // document.getElementById("chefAltEmailErr").innerHTML = "Please Enter Alternate Email ID...!";
        // document.getElementById("chefAltEmail").focus();
        // return false;
    // }
    if (chefAltEmail != "" && chefEmail == chefAltEmail) {
        document.getElementById("chefAltEmailErr").innerHTML = "Email already exists. Please enter another email id!";
        document.getElementById("chefAltEmail").focus();
        return false;
    } 
    if(chefAltEmail != "" && !regEmail.test(chefAltEmail)) {
        document.getElementById("chefAltEmailErr").innerHTML = "Invalid Email ID...!";
        document.getElementById("chefAltEmail").focus();
        return false;
    } 

    var regPhone = /^\d{10}$/;
    var chefPhone = document.getElementById("chefPhone").value;
    if (chefPhone == "" || chefPhone == 0) {
        document.getElementById("chefPhoneErr").innerHTML = "Please Enter Phone Number...!";
        document.getElementById("chefPhone").focus();
        return false;
    }
     if(!regPhone.test(chefPhone)) {
        document.getElementById("chefPhoneErr").innerHTML = "Invalid Phone Number...!";
        document.getElementById("chefPhone").focus();
        return false;
    }  
    var chefAltPhone = document.getElementById("chefAltPhone").value;
    // if (chefAltPhone == "" || chefAltPhone == 0) {
        // document.getElementById("chefAltPhoneErr").innerHTML = "Please Enter Alternate Phone Number...!";
        // document.getElementById("chefAltPhone").focus();
        // return false; 
    // } 
    if (chefAltPhone != "" && chefPhone == chefAltPhone) {
        document.getElementById("chefAltPhoneErr").innerHTML = "Please Enter Different Phone Number...!";
        document.getElementById("chefAltPhone").focus();
        return false;
    }
    if(chefAltPhone != "" && !regPhone.test(chefAltPhone)) {
        document.getElementById("chefAltPhoneErr").innerHTML = "Invalid Phone Number...!";
        document.getElementById("chefAltPhone").focus();
        return false;
    }

    var chefDOB = document.getElementById("chefDOB").value;
    if (chefDOB == "" || chefDOB == 0) {
        document.getElementById("chefDOBErr").innerHTML = "Please select Date Of Birth...!";
        document.getElementById("chefDOB").focus();
        return false;
    } 

   // var regAddress = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/i;
    // Block ! ; ' < >
    var regAddress = /[!;'<>"\\]/;


    var chefAddressline1 = document.getElementById("chefAddressline1").value;
    if (chefAddressline1 == "" || chefAddressline1 == 0) {
        document.getElementById("chefAddressline1Err").innerHTML = "Please Enter Address Line 1...!";
        document.getElementById("chefAddressline1").focus();
        return false;
    } 
    if(regAddress.test(chefAddressline1)) {
        document.getElementById("chefAddressline1Err").innerHTML = "Invalid Address Line 1...! Please remove Special characters";
        document.getElementById("chefAddressline1").focus();
        return false;
    } 

    var chefAddressline2 = document.getElementById("chefAddressline2").value;
    /*
    if (chefAddressline2 == "" || chefAddressline2 == 0) {
        document.getElementById("chefAddressline2Err").innerHTML = "Please Enter Address Line 2...!";
        document.getElementById("chefAddressline2").focus();
        return false;
    }
    */
    if(regAddress.test(chefAddressline2)) {
        document.getElementById("chefAddressline2Err").innerHTML = "Invalid Address Line 2...! Please remove Special characters";
        document.getElementById("chefAddressline2").focus();
        return false;
    }  

    var chefCity = document.getElementById("chefCity").value;
    if (chefCity == "" || chefCity == 0) {
        document.getElementById("chefCityErr").innerHTML = "Please Select city...!";
        document.getElementById("chefCity").focus();
        return false;
    } 
    if(regAddress.test(chefCity)) {
        document.getElementById("chefCityErr").innerHTML = "Invalid City...! Please remove Special characters";
        document.getElementById("chefCity").focus();
        return false;
    } 

     var chefPincode = document.getElementById("chefPincode").value;
    if (chefPincode == "" || chefPincode == 0) {
        document.getElementById("chefPincodeErr").innerHTML = "Please select Pincode...!";
        document.getElementById("chefPincode").focus();
        return false;
    } 

    var chefState = document.getElementById("chefState").value;
    if (chefState == "" || chefState == 0) {
        document.getElementById("chefStateErr").innerHTML = "Please select state...!";
        document.getElementById("chefState").focus();
        return false;
    } 

    var chefNationality = document.getElementById("chefNationality").value;
    if (chefNationality == "" || chefNationality == 0) {
        document.getElementById("chefNationalityErr").innerHTML = "Please select Nationality...!";
        document.getElementById("chefNationality").focus();
        return false;
    } 


   



    var chefLanguagesSpoken = document.getElementById("chefLanguagesSpoken").value;
    // alert(chefLanguagesSpoken);
    if (chefLanguagesSpoken == "" || chefLanguagesSpoken == 0 || chefLanguagesSpoken == 'undefined') {
        document.getElementById("chefLanguagesSpokenErr").innerHTML = "Please select Languages Spoken...!";
        document.getElementById("chefLanguagesSpoken").focus();
        return false;
    } 
   
    var chefAreasofexpertise = document.getElementById("chefAreasofexpertise").value;
    if (chefAreasofexpertise == "" || chefAreasofexpertise == 0) {
        document.getElementById("chefAreasofexpertiseErr").innerHTML = "Please select Areas of expertise...!";
        document.getElementById("chefAreasofexpertise").focus();
        return false;
    }

            var chefAboutSummary = tinymce.get('chefSummary').getContent({ format: 'text' }).trim();
            
            if (chefAboutSummary === "") {
                document.getElementById("chefAboutSummaryErr").innerHTML =
                    "Please Enter Summary...!";
                tinymce.get('chefSummary').focus();
                return false;
            }
            
            // regex to block dangerous characters
            var regAddress = /[!;'<>"\\]/;
            
            if (regAddress.test(chefAboutSummary)) {
                document.getElementById("chefAboutSummaryErr").innerHTML =
                    "Invalid Summary...! Please remove these characters: ! ; ' < > \" \\";
                tinymce.get('chefSummary').focus();
                return false;
            }
            
            // clear error if valid
            document.getElementById("chefAboutSummaryErr").innerHTML = "";


    var re = /(\.jpg|\.pdf|\.png|\.jpeg)$/i;
    var chefProofImage = document.getElementById("chefProofImage").value;
    if (chefProofImage == "" || chefProofImage == 0) {
        document.getElementById("chefProofImageErr").innerHTML = "Please upload Proof...!";
        document.getElementById("chefProofImage").focus();
        return false;
    } 
    if (!re.exec(chefProofImage)) {
        document.getElementById("chefProofImageErr").innerHTML = "Invalid file type...!";
        document.getElementById("chefProofImage").focus();
        return false;
    } 
    var chefProofImageSize = document.getElementById("chefProofImage");
    var chefProofImageFileSize = (chefProofImageSize.files[0].size / (1024*1024)).toFixed(2);
    if(chefProofImageFileSize > 2){
        document.getElementById("chefProofImageErr").innerHTML = "File size must be less than 2 MB!";
        document.getElementById("chefProofImage").focus();
        return false;
    }

    var chefProofExpiryDate = document.getElementById("chefProofExpiryDate").value;
    if (chefProofExpiryDate == "" || chefProofExpiryDate == 0) {
        document.getElementById("chefProofExpiryDateErr").innerHTML = "Please select Proof Expiry Date...!";
        document.getElementById("chefProofExpiryDate").focus();
        return false;
    } 


    var chefWorkPermitImage = document.getElementById("chefWorkPermitImage").value;
    if (chefWorkPermitImage == "" || chefWorkPermitImage == 0) {
        document.getElementById("chefWorkPermitImageErr").innerHTML = "Please upload Work Permit Image...!";
        document.getElementById("chefWorkPermitImage").focus();
        return false;
    }
    if (!re.exec(chefWorkPermitImage)) {
        document.getElementById("chefWorkPermitImageErr").innerHTML = "Invalid file type...!";
        document.getElementById("chefWorkPermitImage").focus();
        return false;
    } 
    var chefWorkPermitImage = document.getElementById("chefWorkPermitImage");
    var chefWorkPermitImageFileSize = (chefWorkPermitImage.files[0].size / (1024*1024)).toFixed(2);
    if(chefWorkPermitImageFileSize > 2){
        document.getElementById("chefWorkPermitImageErr").innerHTML = "File size must be less than 2 MB!";
        document.getElementById("chefWorkPermitImage").focus();
        return false;
    }

    var chefWorkPermitExpiryDate = document.getElementById("chefWorkPermitExpiryDate").value;
    if (chefWorkPermitExpiryDate == "" || chefWorkPermitExpiryDate == 0) {
        document.getElementById("chefWorkPermitExpiryDateErr").innerHTML = "Please select Work Permit Expiry Date...!";
        document.getElementById("chefWorkPermitExpiryDate").focus();
        return false;
    } 

    // var chefCulinaryDegreeImage1 = document.getElementById("chefCulinaryDegreeImage").value;
    // if (chefCulinaryDegreeImage1 == "" || chefCulinaryDegreeImage1 == 0) {
    //     document.getElementById("chefCulinaryDegreeImageErr").innerHTML = "Please upload Culinary Degree Image...!";
    //     document.getElementById("chefCulinaryDegreeImage").focus();
    //     return false;
    // }
    // if (!re.exec(chefCulinaryDegreeImage1)) {
    //     document.getElementById("chefCulinaryDegreeImageErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefCulinaryDegreeImage").focus();
    //     return false;
    // } 
    var chefCulinaryDegreeImage = document.getElementById("chefCulinaryDegreeImage");
    var cuLen = chefCulinaryDegreeImage.files.length; 
    if(cuLen > 0){
        var chefCulinaryDegreeImageFileSize = (chefCulinaryDegreeImage.files[0].size / (1024*1024)).toFixed(2);
        if(chefCulinaryDegreeImageFileSize > 2){
            document.getElementById("chefCulinaryDegreeImageErr").innerHTML = "File size must be less than 2 MB!";
            document.getElementById("chefCulinaryDegreeImage").focus();
            return false;
        }
    }

    var chefAttendedPFTraining = document.getElementById("chefAttendedPFTraining").value;
    if (chefAttendedPFTraining == "" || chefAttendedPFTraining == 0) {
        document.getElementById("chefAttendedPFTrainingErr").innerHTML = "Please select any option...!";
        document.getElementById("chefAttendedPFTraining").focus();
        return false; 
    } 
    var chefCookingExperience = document.getElementById("chefCookingExperience").value; 
    if (chefCookingExperience == "" || chefCookingExperience == 0) {
        document.getElementById("chefCookingExperienceErr").innerHTML = "Please enter Cooking Experience...!";
        document.getElementById("chefCookingExperience").focus();
        return false;
    } 
    if(regAddress.test(chefCookingExperience)) {
        document.getElementById("chefCookingExperienceErr").innerHTML = "Invalid content...! Please remove Special characters";
        document.getElementById("chefCookingExperience").focus();
        return false;
    } 
 

    // var chefPreferredDays = document.getElementById("chefPreferredDays").value;
    // if (chefPreferredDays == "" || chefPreferredDays == 0) {
    //     document.getElementById("chefPreferredDaysErr").innerHTML = "Please select Preferred Days...!";
    //     document.getElementById("chefPreferredDays").focus();
    //     return false;
    // } 
   
    // var chefPreferredWorkTime = document.getElementById("chefPreferredWorkTime").value;
    // if (chefPreferredWorkTime == "" || chefPreferredWorkTime == 0) {
    //     document.getElementById("chefPreferredWorkTimeErr").innerHTML = "Please select Preferred Work Time...!";
    //     document.getElementById("chefPreferredWorkTime").focus();
    //     return false;
    // } 

    var chefHourlyCharges = document.getElementById("chefHourlyCharges").value;
    if (chefHourlyCharges == "" || chefHourlyCharges == 0) {
        document.getElementById("chefHourlyChargesErr").innerHTML = "Please enter Hourly Charges...!";
        document.getElementById("chefHourlyCharges").focus();
        return false;
    }

    var chefDishesSupported = document.getElementById("chefDishesSupported").value;
    if (chefDishesSupported == "" || chefDishesSupported == 0) {
        document.getElementById("chefDishesSupportedErr").innerHTML = "Please select the dishes you support...!";
        document.getElementById("chefDishesSupported").focus();
        return false;
    } 

    var chefProfilePhoto = document.getElementById("chefProfilePhoto").value;
    if (chefProfilePhoto == "" || chefProfilePhoto == 0) {
        document.getElementById("chefProfilePhotoErr").innerHTML = "Please upload Profile Photo...!";
        document.getElementById("chefProfilePhoto").focus();
        return false;
    }
    if (!re.exec(chefProfilePhoto)) {
        document.getElementById("chefProfilePhotoErr").innerHTML = "Invalid file type...!";
        document.getElementById("chefProfilePhoto").focus();
        return false;
    } 
    var chefProfilePhoto = document.getElementById("chefProfilePhoto");
    var chefProfilePhotoFileSize = (chefProfilePhoto.files[0].size / (1024*1024)).toFixed(2);
    if(chefProfilePhotoFileSize > 2){
        document.getElementById("chefProfilePhotoErr").innerHTML = "File size must be less than 2 MB!";
        document.getElementById("chefProfilePhoto").focus();
        return false;
    } 

    /*
    var chefCookingVideo = document.getElementById("chefCookingVideo").value;
    if (chefCookingVideo == "" || chefCookingVideo == 0) {
        document.getElementById("chefCookingVideoErr").innerHTML = "Please enter cooking video link...!";
        document.getElementById("chefCookingVideo").focus();
        return false;
    }
    */
    
    // var recookvideo = /(\.mp4)$/i;
    // if (!recookvideo.exec(chefCookingVideo)) {
    //     document.getElementById("chefCookingVideoErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefCookingVideo").focus();
    //     return false;
    // } 
    // var chefCookingVideo = document.getElementById("chefCookingVideo");
    // var chefCookingVideoFileSize = (chefCookingVideo.files[0].size / 1024 / 1024).toFixed(2);
    // if(chefCookingVideoFileSize > 10){
    //     document.getElementById("chefCookingVideoErr").innerHTML = "File size must be less than 10 MB!";
    //     document.getElementById("chefCookingVideo").focus();
    //     return false;
    // } 


    var chefInsuranceProof = document.getElementById("chefInsuranceProof").value;
    if (chefInsuranceProof == "" || chefInsuranceProof == 0) {
        document.getElementById("chefInsuranceProofErr").innerHTML = "Please upload Insurance Proof...!";
        document.getElementById("chefInsuranceProof").focus();
        return false;
    }
    if (!re.exec(chefInsuranceProof)) {
        document.getElementById("chefInsuranceProofErr").innerHTML = "Invalid file type...!";
        document.getElementById("chefInsuranceProof").focus();
        return false;
    } 
    var chefInsuranceProof = document.getElementById("chefInsuranceProof");
    var chefInsuranceProofFileSize = (chefInsuranceProof.files[0].size / (1024*1024)).toFixed(2);
    if(chefInsuranceProofFileSize > 2){
        document.getElementById("chefInsuranceProofErr").innerHTML = "File size must be less than 2 MB!";
        document.getElementById("chefInsuranceProof").focus();
        return false;
    } 
    var chefInsuranceProofExpiryDate = document.getElementById("chefInsuranceProofExpiryDate").value; 
    if (chefInsuranceProofExpiryDate == "" || chefInsuranceProofExpiryDate == 0) {
        document.getElementById("chefInsuranceProofExpiryDateErr").innerHTML = "Please select Insurance Proof Expiry Date...!";
        document.getElementById("chefInsuranceProofExpiryDate").focus();
        return false;
    } 

    var chefFoodHandlersLicenseImage = document.getElementById("chefFoodHandlersLicenseImage").value;
    if (chefFoodHandlersLicenseImage == "" || chefFoodHandlersLicenseImage == 0) {
        document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "Please upload Food Handlers License Image...!";
        document.getElementById("chefFoodHandlersLicenseImage").focus();
        return false;
    }
    if (!re.exec(chefFoodHandlersLicenseImage)) {
        document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "Invalid file type...!";
        document.getElementById("chefFoodHandlersLicenseImage").focus();
        return false;
    } 
    var chefFoodHandlersLicenseImage = document.getElementById("chefFoodHandlersLicenseImage");
    var chefFoodHandlersLicenseImageFileSize = (chefFoodHandlersLicenseImage.files[0].size / (1024*1024)).toFixed(2);
    if(chefFoodHandlersLicenseImageFileSize > 2){
        document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "File size must be less than 2 MB!";
        document.getElementById("chefFoodHandlersLicenseImage").focus();
        return false;
    } 


    var chefFoodHandlersLicenseExpiryDate = document.getElementById("chefFoodHandlersLicenseExpiryDate").value;
    if (chefFoodHandlersLicenseExpiryDate == "" || chefFoodHandlersLicenseExpiryDate == 0) {
        document.getElementById("chefFoodHandlersLicenseExpiryDateErr").innerHTML = "Please select Food Handlers License Expiry Date...!";
        document.getElementById("chefFoodHandlersLicenseExpiryDate").focus();
        return false;
    } 



    var iagree = document.getElementById("iagree").checked;
    if (iagree == false) {
        document.getElementById("iagreeErr").innerHTML = "Please select checkbox...!";
        document.getElementById("iagree").focus();
        return false;
    } 
    
    return true;
}
</script> 