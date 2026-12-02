/* Signup form script (signup-demo), moved out of the static page. REST URL comes from window.ZA_SIGNUP. */
$('.numeric').keyup(function () {
    var val = $(this).val();
    if (isNaN(val)) {
      val = val.replace(/[^0-9\.]/g, '');
      if (val.split('.').length > 2)
    	val = val.replace(/\.+$/, "");
    }
    $(this).val(val);
});

function logError(randomNo, message, errorDetails) {
    fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.logUrl) || '/wp-json/api/v1/log_error'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            randomNo: randomNo, 
            message: message, 
            error: JSON.stringify(errorDetails) 
        })
    }).then(res => res.json())
      .then(response => console.log('Error logged:', response))
      .catch(err => console.error('Failed to log error:', err));
}

	
// function openWhatsAppSignupModal(event) {
//     try {
//         event.preventDefault();
//         $('#lerror, #werror, #eerror, #merror, #wuerror, #terror, #aerror').addClass('d-none').html('');

//         // Validate input fields
//         if (!checkValidationErrors()) return;

//         const formData = {
//             legal_name: $.trim($("#lename").val()),
//             waba_name: $.trim($("#wabaname").val()),
//             email: $.trim($("#email").val()),
//             phone: $.trim($("#telephone").val()),
//             weburl: $.trim($("#url").val()),
//             plan: 'yearly',
//             address: $.trim($("#address").val()),
//             terms: $('#terms').prop('checked')
//         };

//         const randomNo = Math.floor(Math.random() * 9000000000) + 1000000000;

//         const requestPayload = {
//             randomNo,
//             dataObjToSend: formData
//         };

//         // First API call
//         fetch('/wp-json/api/v1/save_fb_demo_data', {
//             method: 'POST',
//             headers: { 'Content-Type': 'application/json' },
//             body: JSON.stringify(requestPayload)
//         })
//         .then(res => res.json())
//         .then(result => {
//             if (result.status !== 200) {
//                 logError('Failed to save data in WordPress', result);
//                 return;
//             }
//         })
//         .catch(error => logError('Error saving data in WordPress', error));

//         // Disable login button and initiate Facebook login
//         $('.fbLoginBtn').prop('disabled', true);

//         FB.login(response => {
//             $('.fbLoginBtn').prop('disabled', false);
//             if (!response.authResponse) return;

//             const fbData = { 
//                 ...formData,
//                 randomNo, 
//                 authResponse: response.authResponse 
//             };

//             fetch('/wp-json/api/v1/save_fb_demo_data', {
//                 method: 'POST',
//                 headers: { 'Content-Type': 'application/json' },
//                 body: JSON.stringify({ randomNo, dataObjToSend: fbData })
//             })
//             .then(res => res.json())
//             .then(result => {
//                 if (result.data !== 1) {
//                     logError('Failed to send data to 11zametaform', result);
//                     return;
//                 }

//                 // Sending data to external API
//                 // fetch('https://admin.11za.in/11zaMetaform', {
//                 //     method: 'POST',
//                 //     headers: { 'Content-Type': 'application/json' },
//                 //     body: JSON.stringify(fbData)
//                 // })
//                 // .then(res => res.json())
//                 // .then(res => {
//                 //     if (res.Status === 200 && res.IsSuccess) {
//                 //         $('.text-message').html(`<div class="contact-form-success alert alert-success mt-4"><span>${res.Message}</span></div>`);
//                 //     } else {
//                 //         logError('Failed response from 11zametaform', res);
//                 //     }
//                 // })
//                 // .catch(error => logError('Error sending data to 11zametaform', error));
//             }).catch(error => logError('Error saving FB data in WordPress', error));
//         }, {
//             config_id: '853148303121994',
//             response_type: 'code',
//             override_default_response_type: true,
//             extras: { setup: { "solutionID": "851651536751222" } }
//         });

//     } catch (error) {
//         logError('Unexpected error in openWhatsAppSignupModal', error);
//     }
// }

function openWhatsAppSignupModal(event) {
    try {
        event.preventDefault();
        $('#lerror, #werror, #eerror, #merror, #wuerror, #terror, #aerror').addClass('d-none').html('');

        if (!checkValidationErrors()) return;

        const formData = {
            legal_name: $.trim($("#lename").val()),
            waba_name: $.trim($("#wabaname").val()),
            email: $.trim($("#email").val()),
            phone: $.trim($("#telephone").val()),
            weburl: $.trim($("#url").val()),
            plan: 'yearly',
            address: $.trim($("#address").val()),
            terms: $('#terms').prop('checked')
        };

        const randomNo = Math.floor(Math.random() * 9000000000) + 1000000000;
        const requestPayload = {
            randomNo,
            dataObjToSend: formData
        };

        fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.demoUrl) || '/wp-json/api/v1/save_fb_demo_data'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(requestPayload)
        }).then(res => res.json()).then(result => {
            if (result.status !== 200) {
                logError(randomNo, 'Failed to save data in WordPress', result);
                return;
            }

            // Facebook login initiate karna yahi par move kar diya taki agar pehla step fail ho to aage na badhe.
            $('.fbLoginBtn').prop('disabled', true);
            FB.login(response => {
                $('.fbLoginBtn').prop('disabled', false);
                if (!response.authResponse) return;

                const fbData = { 
                    ...formData,
                    randomNo, 
                    authResponse: response.authResponse 
                };

                fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.demoUrl) || '/wp-json/api/v1/save_fb_demo_data'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ randomNo, dataObjToSend: fbData })
                }).then(res => res.json()).then(result => {
                    if (result.data !== 1) {
                        logError(randomNo, 'Failed to send data to 11zametaform', result);
                    }
                }).catch(error => logError(randomNo, 'Error saving FB data in WordPress', error));
            }, {
                config_id: '853148303121994',
                response_type: 'code',
                override_default_response_type: true,
                extras: { setup: { "solutionID": "2301794216985187" }, "featureType": "whatsapp_business_app_onboarding", "sessionInfoVersion": "3"}
            });
        }).catch(error => logError(randomNo, 'Error saving data in WordPress', error));
    } catch (error) {
        logError(randomNo, 'Unexpected error in openWhatsAppSignupModal', error);
    }
}

// "sessionInfoVersion": 2,
function isValidPhoneNumber(phone) {
	var phoneRegex = /^[0-9]{7,15}$/;
	return phoneRegex.test(phone);
}

function checkValidationErrors() {
    let isValid = true;

    const lename = document.getElementById('lename');
    const wabaname = document.getElementById('wabaname');
    const email = document.getElementById('email');
    const telephone = document.getElementById('telephone');
    const url = document.getElementById('url');
    const planType = document.getElementById('plan_type');
    const address = document.getElementById('address');
    const terms = document.getElementById('terms');

    // Clear any existing error messages
    document.getElementById('lerror').classList.add('d-none');
    document.getElementById('werror').classList.add('d-none');
    document.getElementById('eerror').classList.add('d-none');
    document.getElementById('merror').classList.add('d-none');
    document.getElementById('wuerror').classList.add('d-none');
    document.getElementById('perror').classList.add('d-none');
    document.getElementById('aerror').classList.add('d-none');
    document.getElementById('terror').classList.add('d-none');

    // Perform individual validations, setting `isValid` to false if any validation fails
    if (lename.value.trim() === '') {
        document.getElementById('lerror').textContent = 'Please enter Legal Entity Name.';
        document.getElementById('lerror').classList.remove('d-none');
        isValid = false;
    }

    if (wabaname.value.trim() === '') {
        document.getElementById('werror').textContent = 'Please enter WABA Name.';
        document.getElementById('werror').classList.remove('d-none');
        isValid = false;
    }

    if (email.value.trim() === '' || !validateEmail(email.value)) {
        document.getElementById('eerror').textContent = 'Please enter a valid Email ID.';
        document.getElementById('eerror').classList.remove('d-none');
        isValid = false;
    }

    if (telephone.value.trim() === '') {
        document.getElementById('merror').textContent = 'Please enter a valid Phone Number.';
        document.getElementById('merror').classList.remove('d-none');
        isValid = false;
    }

    if (url.value.trim() === '') {
        document.getElementById('wuerror').textContent = 'Please enter Website URL.';
        document.getElementById('wuerror').classList.remove('d-none');
        isValid = false;
    }

    if (planType.value.trim() === '') {
        document.getElementById('perror').textContent = 'Please select a Plan Type.';
        document.getElementById('perror').classList.remove('d-none');
        isValid = false;
    }

    if (address.value.trim() === '') {
        document.getElementById('aerror').textContent = 'Please enter an Address.';
        document.getElementById('aerror').classList.remove('d-none');
        isValid = false;
    }

    if (!terms.checked) {
        document.getElementById('terror').textContent = 'You must agree to the Terms and Conditions.';
        document.getElementById('terror').classList.remove('d-none');
        isValid = false;
    }

    return isValid;
}

function validateEmail(email) {
    const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^\d{7,15}$/;
    return re.test(phone);
}

 (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));

  window.fbAsyncInit = function () {
    FB.init({
    appId: '280829531162725',
      autoLogAppEvents: true,
	  cookie: true,
      xfbml: true,
      version: 'v24.0'
    });
  };

