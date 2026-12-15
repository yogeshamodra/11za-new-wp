/* Signup form script (signup-stunningworks), moved out of the static page. REST URL comes from window.ZA_SIGNUP. */
    /* ============================================================
     * Embedded Signup Config — sirf yahi change karna future me
     * ============================================================ */
    const ES_CONFIG = {
        appId:      '280829531162725',
        config_id:  '853148303121994',
        solutionID: '2301794216985187'   // (Meta Cloud API direct)
    };

    // ES FINISH event se milne wala data (waba_id, phone_number_id)
    let sessionInfo = null;

    /* ============================================================
     * postMessage listener — sessionInfoVersion 3
     * ============================================================ */
    window.addEventListener('message', (event) => {
        if (!event.origin.endsWith('facebook.com')) return;
        try {
            const data = JSON.parse(event.data);
            if (data.type === 'WA_EMBEDDED_SIGNUP') {
                console.log('ES event:', data);
                if (data.event === 'FINISH' || data.event === 'FINISH_ONLY_WABA' || data.event === 'FINISH_WHATSAPP_BUSINESS_APP_ONBOARDING') {
                    // data.data = { phone_number_id, waba_id, business_id }
                    sessionInfo = data.data || null;
                    console.log('[ES DEBUG] sessionInfo set to:', sessionInfo);
                } else if (data.event === 'CANCEL') {
                    console.warn('ES cancelled at step:', data.data ? data.data.current_step : 'unknown');
                } else if (data.event === 'ERROR') {
                    console.error('ES error:', data.data ? data.data.error_message : 'unknown');
                }
            }
        } catch (e) {
            // Non-JSON messages ignore karo
        }
    });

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
			$('#lerror, #werror, #eerror, #merror, #wuerror, #terror, #aerror').addClass('d-none').html('');
			
			const isSaveData = checkValidationErrors();
            if (!isSaveData) {
				return;
			}

			sessionInfo = null; // har attempt pe reset
			
			var hiddenvalue = $.trim($("#stunningworks").val());
			var legal_name = $.trim($("#lename").val());
			var waba_name = $.trim($("#wabaname").val());
			var email = $.trim($("#email").val());
			var phone = $.trim($("#telephone").val());
			var weburl = $.trim($("#url").val());
			var address = $.trim($("#address").val());
			var terms = $('#terms').prop('checked');
			
			let firstObjToSend = {
			    hiddenvalue : hiddenvalue,
			    legal_name : legal_name,
                waba_name : waba_name,
                email : email,
                phone : phone,
                weburl : weburl,
                plan : 'yearly',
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
			}).then((res) => res.json()).then((result) => {
				console.log('Save Data to DB', result);
				if (result.status == 200) {
				  console.log('Data saved successfully');
				} else {
				  console.log('Failed to save data to db');
				}}).catch((error) => {
				console.error('Error:', error);
			  });

			$('.fbLoginBtn').prop('disabled', true);
			
			FB.login(function (response) {
			  console.log('FB.login response', response);
			  $('.fbLoginBtn').prop('disabled', false);
			  
			  if (response.authResponse != null && response.authResponse) {

				// sessionInfo postMessage se aata hai — FB.login callback ke
                // time tak normally aa chuka hota hai; safety ke liye chhota wait
				// setTimeout(function () {
				// 	var dataToSend = {
				// 		hiddenvalue: 'REPLACE_WITH_STUNNINGWORKS_PARTNER_ID',
				// 		partnerName: 'stunningworks',
				// 		legal_name: legal_name,
				// 		waba_name: waba_name,
				// 		email: email,
				// 		phone: phone,
				// 		weburl:weburl,
				// 		plan:'yearly',
				// 		address: address,
				// 		type:hiddenvalue,
				// 		terms : terms,
				// 		randomNo : randomNo,
				// 		appId: ES_CONFIG.appId,
				// 		authResponse: response.authResponse,
				// 		sessionInfo: sessionInfo   // { waba_id, phone_number_id, business_id } | null
				// 	};
					
				// 	let newObj1 = {
				// 		randomNo: randomNo,
				// 		dataObjToSend: dataToSend
				// 	};

				// 	fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
				// 	  method: 'POST',
				// 	  headers: {
				// 		'Content-Type': 'application/json'
				// 	  },
				// 	  body: JSON.stringify(newObj1)
				// 	}).then((res) => res.json())
				// 	  .then((result) => {
				// 		if (result.data == 1) {
				// 			fetch('https://admin.11za.in/11zaMetaform/cloud11zasignup', {
				// 			  method: 'POST',
				// 			  headers: {
				// 				'Content-Type': 'application/json'
				// 			  },
				// 			  body: JSON.stringify(dataToSend)
				// 			}).then((res) => res.json())
				// 			  .then((res) => {
				// 				if (res.Status == 200 && res.IsSuccess == true) {
				// 					$('.text-message').html(
				// 						'<div class="contact-form-success alert alert-success mt-4"><span>' + res.Message + '</span></div>'
				// 					);
				// 				} else {
				// 					console.log('11zaMetaform response', res);
				// 					$('.text-message').html(
				// 						'<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
				// 					);
				// 				}
				// 			}).catch((error) => {
				// 				console.error('11zaMetaform Error:', error);
				// 				$('.text-message').html(
				// 					'<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
				// 				);
				// 			});
				// 		} else {
				// 		  console.log('Failed to send data to 11zametaform');
				// 		}
				// 	 }).catch((error) => {
				// 		console.error('Error:', error);
				// 	  });
				// }, 500);

				setTimeout(function () {
					var dataToSend = {
						hiddenvalue: '6b2135bfa3400cc6f5393426',
						partnerName: 'stunningworks',
						legal_name: legal_name,
						waba_name: waba_name,
						email: email,
						phone: phone,
						weburl: weburl,
						plan: 'yearly',
						address: address,
						type: hiddenvalue,
						terms: terms,
						randomNo: randomNo,
						appId: ES_CONFIG.appId,
						authResponse: response.authResponse,
						sessionInfo: sessionInfo
					};

					let newObj1 = {
						randomNo: randomNo,
						dataObjToSend: dataToSend
					};

					// Step 3a: save_fb_data ab sirf best-effort logging — fail ho to bhi aage badhega
					fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify(newObj1)
					}).then((res) => res.json())
					.then((result) => {
						if (result.data == 1) {
							console.log('Signup data saved to WP');
						} else {
							console.warn('WP save_fb_data returned failure (ignored):', result);
						}
					}).catch((error) => {
						console.warn('WP save_fb_data failed (ignored, continuing):', error);
					});

					// Step 3b: Backend onboarding — ab independent, save_fb_data se depend nahi
					fetch('https://admin.11za.in/11zaMetaform/cloud11zasignup', {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify(dataToSend)
					}).then((res) => res.json())
					.then((res) => {
						if (res.Status == 200 && res.IsSuccess == true) {
							$('.text-message').html(
								'<div class="contact-form-success alert alert-success mt-4"><span>' + res.Message + '</span></div>'
							);
						} else {
							console.log('11zaMetaform response', res);
							$('.text-message').html(
								'<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
							);
						}
					}).catch((error) => {
						console.error('11zaMetaform Error:', error);
						$('.text-message').html(
							'<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
						);
					});
				}, 500);
			  }
			}, {
			  config_id: ES_CONFIG.config_id,
			  response_type: 'code',
			  override_default_response_type: true,
			  extras: {
				setup: {
				  "solutionID": ES_CONFIG.solutionID
				},
				"featureType": "whatsapp_business_app_onboarding", 
				"sessionInfoVersion": "3"
			  }
			});
		} catch (error) {
			console.error('catch Error:', error);
			$('.fbLoginBtn').prop('disabled', false);
		}	
  	}


function checkValidationErrors() {
    let isValid = true;

    const lename = document.getElementById('lename');
    const wabaname = document.getElementById('wabaname');
    const email = document.getElementById('email');
    const telephone = document.getElementById('telephone');
    const url = document.getElementById('url');
    const address = document.getElementById('address');
    const terms = document.getElementById('terms');

    document.getElementById('lerror').classList.add('d-none');
    document.getElementById('werror').classList.add('d-none');
    document.getElementById('eerror').classList.add('d-none');
    document.getElementById('merror').classList.add('d-none');
    document.getElementById('wuerror').classList.add('d-none');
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

    if (telephone.value.trim() === '' || !validatePhone(telephone.value.trim())) {
        document.getElementById('merror').textContent = 'Please enter a valid Phone Number (7-15 digits with country code).';
        document.getElementById('merror').classList.remove('d-none');
        isValid = false;
    }

    if (url.value.trim() === '') {
        document.getElementById('wuerror').textContent = 'Please enter Website URL.';
        document.getElementById('wuerror').classList.remove('d-none');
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

