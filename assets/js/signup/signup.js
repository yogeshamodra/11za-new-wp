/* Signup form script (signup), moved out of the static page. REST URL comes from window.ZA_SIGNUP. */
	$('.numeric').keyup(function () {
		var val = $(this).val();
		if (isNaN(val)) {
		  val = val.replace(/[^0-9\.]/g, '');
		  if (val.split('.').length > 2)
			val = val.replace(/\.+$/, "");
		}
		$(this).val(val);
	  });
	
	function openWhatsAppSignupModal(event) {
		try {
			event.preventDefault();
			$('#lerror, #werror, #eerror, #merror, #wuerror, #terror, #perror, #aerror').addClass('d-none').html('');
			
			const isSaveData = checkValidationErrors();
            if (!isSaveData) {
				return;
			}
			
			var legal_name = $.trim($("#lename").val());
			var waba_name = $.trim($("#wabaname").val());
			var email = $.trim($("#email").val());
			var phone = $.trim($("#telephone").val());
			var weburl = $.trim($("#url").val());
			var plan = $.trim($("#plan_type").val());
			var address = $.trim($("#address").val());
			var terms = $('#terms').prop('checked');
			
			let firstObjToSend = {
			    legal_name : legal_name,
                waba_name : waba_name,
                email : email,
                phone : phone,
                weburl : weburl,
                plan : plan,
                address : address,
				terms : terms
			};
			
			const randomNo = Math.floor(Math.random() * 9000000000) + 1000000000;
			
			let newObj = {
				randomNo: randomNo,
				dataObjToSend: firstObjToSend
			};
			
			fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
			  method: 'POST',
			  headers: {
				'Content-Type': 'application/json'
			  },
			  body: JSON.stringify(newObj)
			}).then((res) => res.json())
			  .then((result) => {
				console.log('Save Data to DB', result);
				if (result.status == 200) {
				  console.log('Data saved successfully');
				} else {
				  console.log('Failed to save data to db');
				}
			 }).catch((error) => {
				console.error('Error:', error);
			  });

			$('.fbLoginBtn').prop('disabled', true);
			
			FB.login(function (response) {
			  console.log('FB.login response', response);
			  $('.fbLoginBtn').prop('disabled', false);
			  if(response.status === 'connected'){
			  	console.log('connected with fb');
			  } else {
			  	console.log('not connected with fb');
			  }
			  if (response.authResponse != null && response.authResponse) {
				var dataToSend = {
					legal_name: legal_name,
					waba_name: waba_name,
					email: email,
					phone: phone,
					weburl:weburl,
					plan: plan,
					address: address,
					terms : terms,
					randomNo : randomNo,
					authResponse: response.authResponse
				};
				
				let newObj1 = {
					randomNo: randomNo,
					dataObjToSend: dataToSend
				};

				fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
				  method: 'POST',
				  headers: {
					'Content-Type': 'application/json'
				  },
				  body: JSON.stringify(newObj1)
				}).then((res) => res.json())
				  .then((result) => {
					if (result.data == 1) {
					  console.log('Data saved successfully');
						fetch('https://admin.11za.in/11zaMetaform', {
						  method: 'POST',
						  headers: {
							'Content-Type': 'application/json'
						  },
						  body: JSON.stringify(dataToSend)
						}).then((res) => {
							console.log('then res', res);
							if(res.Status == 200 && res.IsSuccess == true){
								let output = `<div class="contact-form-success alert alert-success mt-4"><span>${res.Message}</span></div>`;
								$('.text-message').html(output);   
							}
						}).catch((error) => {
							console.error('Error:', error);
						  });
					} else {
					  console.log('Failed to save data');
					}
				 }).catch((error) => {
					console.error('Error:', error);
				  });
			  }
			}, {
			  config_id: '853148303121994',
			  response_type: 'code',
			  override_default_response_type: true,
			  extras: {
				setup: {
				  "solutionID": "851651536751222"
				},
				"featureType": "whatsapp_business_app_onboarding", 
				"sessionInfoVersion": "3"
			  }
			});
		} catch (error) {
			console.error('catch Error:', error);
		}	
  	}
	
// "sessionInfoVersion": 2,

// 	function isValidPhoneNumber(phone) {
// 		var phoneRegex = /^[0-9]{7,15}$/;
// 		return phoneRegex.test(phone);
// 	}
	
// 	var isValid = false;
// 	function checkValidationErrors() {
// 		if($.trim($("#lename").val())){
// 			$('#lerror').addClass('d-none').html('');
// 			isValid = true;
// 		} else {
// 			$('#lerror').removeClass('d-none').html('Legal Entity Name is required');
// 			isValid = false;
// 		}
		
// 		if($.trim($("#wabaname").val())){
// 			$('#werror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#werror').removeClass('d-none').html('WABA Name is required');
// 			isValid = false;
// 		}
		
// 		if($.trim($("#email").val())){
// 			$('#eerror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#eerror').removeClass('d-none').html('Email Id is required');
// 				isValid = false;
// 		}
		
// 		if ($("#telephone").val()) {
// 			var telephoneNumber = $.trim($("#telephone").val());
// 			if (telephoneNumber.length < 7 || !isValidPhoneNumber(telephoneNumber)) {
// 				$('#merror').removeClass('d-none').html('Phone Number should contain at least 7 digits and maximum of 15 digits excluding special chaarcters');
// 				isValid = false;
// 				return false;
// 			} else {
// 				$('#merror').addClass('d-none').html('');
// 				isValid = true;
// 			}
// 		} else {
// 			$('#merror').removeClass('d-none').html('Phone Number is required');
// 			isValid = false;
// 		}
		
// 		if($.trim($("#url").val())){
// 			$('#wuerror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#wuerror').removeClass('d-none').html('Website Url is required');
// 			isValid = false;
// 		}
		
// 		if($.trim($("#plan_type").val())){
// 			$('#perror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#perror').removeClass('d-none').html('Please Select Plan Type');
// 			isValid = false;
// 		}
		
// 		if($.trim($("#address").val())){
// 			$('#aerror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#aerror').removeClass('d-none').html('Address is required');
// 			isValid = false;
// 		}
		
// 		if( $('#terms').prop('checked') == true){
// 			$('#terror').addClass('d-none').html('');
// 			isValid = true;
// 		}else{
// 			$('#terror').removeClass('d-none').addClass('mb-10').html('Terms and conditions is required');
// 			$('#terms').parent().addClass('mb-0');
// 			isValid = false;
// 		}
// 	}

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

