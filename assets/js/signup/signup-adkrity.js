/* Signup form script (signup-adkrity), moved out of the static page. REST URL comes from window.ZA_SIGNUP. */
    /* ============================================================
     * Embedded Signup Config — sirf yahi change karna future me
     * ============================================================ */
    const ES_CONFIG = {
        appId:      '280829531162725',
        config_id:  '853148303121994',
        solutionID: '2301794216985187'   // AdKrity (Meta Cloud API direct)
    };

    // ES FINISH event se milne wala data (waba_id, phone_number_id)
    let sessionInfo = null;

    /* ============================================================
     * postMessage listener — sessionInfoVersion 3
     * ES popup complete hone par Meta yahan waba_id + phone_number_id
     * bhejta hai. Isko capture karke backend ko forward karte hain.
     * ============================================================ */
    window.addEventListener('message', (event) => {
        // if (!event.origin.endsWith('facebook.com')) return;
         // TEMPORARY DEBUG — sab kuch log karo, origin filter se pehle
        console.log('RAW postMessage received | origin:', event.origin, '| data:', event.data);

        if (!event.origin.endsWith('facebook.com')) {
            console.log('Ignored — origin mismatch:', event.origin);
            return;
        }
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
            // Non-JSON messages (dusre scripts ke) ignore karo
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
            $('#lerror, #werror, #eerror, #merror, #wuerror, #terror, #perror, #aerror').addClass('d-none').html('');

            if (!checkValidationErrors()) return;

            sessionInfo = null; // har attempt pe reset

            const formData = {
                legal_name: $.trim($("#lename").val()),
                waba_name:  $.trim($("#wabaname").val()),
                email:      $.trim($("#email").val()),
                phone:      $.trim($("#telephone").val()),
                weburl:     $.trim($("#url").val()),
                plan:       $.trim($("#plan_type").val()),
                address:    $.trim($("#address").val()),
                terms:      $('#terms').prop('checked')
            };

            const randomNo = Math.floor(Math.random() * 9000000000) + 1000000000;

            // Step 1: Form data pehle hi save (ES fail ho to bhi lead capture)
            fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ randomNo: randomNo, dataObjToSend: formData })
            }).then((res) => res.json())
              .then((result) => {
                if (result.status == 200) {
                    console.log('Pre-signup data saved');
                } else {
                    console.log('Failed to save pre-signup data', result);
                }
            }).catch((error) => console.error('Error:', error));

            $('.fbLoginBtn').prop('disabled', true);

            // Step 2: Embedded Signup launch (AdKrity solution)
            FB.login(function (response) {
                console.log('FB.login response', response);
                $('.fbLoginBtn').prop('disabled', false);

                if (!(response.authResponse && response.authResponse.code)) {
                    console.log('Signup not completed / cancelled');
                    return;
                }

                // sessionInfo postMessage se aata hai — FB.login callback ke
                // time tak normally aa chuka hota hai; safety ke liye chhota wait
                setTimeout(function () {
                    const dataToSend = {
                        ...formData,
                        randomNo: randomNo,
						appId: ES_CONFIG.appId, 
                        authResponse: response.authResponse,       // { code: '...' }
                        sessionInfo: sessionInfo                   // { waba_id, phone_number_id, business_id } | null
                    };

                    // Step 3: Complete data save
                    // fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
                    //     method: 'POST',
                    //     headers: { 'Content-Type': 'application/json' },
                    //     body: JSON.stringify({ randomNo: randomNo, dataObjToSend: dataToSend })
                    // }).then((res) => res.json())
                    //   .then((result) => {
                    //     if (result.data == 1) {
                    //         console.log('Signup data saved');

                    //         // Step 4: Backend onboarding trigger
                    //         // (code exchange + subscribed_apps + register backend pe hoga)
                    //         fetch('https://admin.11za.in/11zaMetaform/cloud11zasignup', {
                    //             method: 'POST',
                    //             headers: { 'Content-Type': 'application/json' },
                    //             body: JSON.stringify(dataToSend)
                    //         }).then((res) => res.json())
                    //           .then((res) => {
                    //             if (res.Status == 200 && res.IsSuccess == true) {
                    //                 $('.text-message').html(
                    //                     '<div class="contact-form-success alert alert-success mt-4"><span>' + res.Message + '</span></div>'
                    //                 );
                    //             } else {
                    //                 console.log('11zaMetaform response', res);
                    //                 $('.text-message').html(
                    //                     '<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
                    //                 );
                    //             }
                    //         }).catch((error) => {
                    //             console.error('11zaMetaform Error:', error);
                    //             $('.text-message').html(
                    //                 '<div class="contact-form-success alert alert-success mt-4"><span>Signup received! Our team will activate your account shortly.</span></div>'
                    //             );
                    //         });
                    //     } else {
                    //         console.log('Failed to save signup data');
                    //     }
                    // }).catch((error) => console.error('Error:', error));

                    // Step 3a: save_fb_data ab sirf "best-effort logging" hai — 
                    // iska success/fail ab cloud11zasignup ko block/depend nahi karega
                    fetch(((window.ZA_SIGNUP && window.ZA_SIGNUP.saveUrl) || '/wp-json/api/v1/save_fb_data'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ randomNo: randomNo, dataObjToSend: dataToSend })
                    }).then((res) => res.json())
                    .then((result) => {
                        if (result.data == 1 || result.status == 200) {
                            console.log('Signup data saved to WP');
                        } else {
                            console.warn('WP save_fb_data returned failure (ignored, continuing):', result);
                        }
                    }).catch((error) => {
                        // ERR_CONNECTION_CLOSED ya koi bhi network error yahan silently log hoga,
                        // lekin niche wali cloud11zasignup call ab isse independent chalegi
                        console.warn('WP save_fb_data failed (ignored, continuing):', error);
                    });

                    // Step 3b: Backend onboarding trigger — ab ye save_fb_data ke .then() ke
                    // andar NAHI hai, isliye ye HAMESHA chalega chahe upar wala fail/success ho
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

            }, {
                config_id: ES_CONFIG.config_id,
                response_type: 'code',
                override_default_response_type: true,
                extras: {
                    setup: {
                        solutionID: ES_CONFIG.solutionID
                    },
                    featureType: 'whatsapp_business_app_onboarding',
                    sessionInfoVersion: '3'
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
        const planType = document.getElementById('plan_type');
        const address = document.getElementById('address');
        const terms = document.getElementById('terms');

        ['lerror','werror','eerror','merror','wuerror','perror','aerror','terror'].forEach(function(id){
            document.getElementById(id).classList.add('d-none');
        });

        if (lename.value.trim() === '') {
            showError('lerror', 'Please enter Legal Entity Name.');
            isValid = false;
        }
        if (wabaname.value.trim() === '') {
            showError('werror', 'Please enter WABA Name.');
            isValid = false;
        }
        if (email.value.trim() === '' || !validateEmail(email.value)) {
            showError('eerror', 'Please enter a valid Email ID.');
            isValid = false;
        }
        if (telephone.value.trim() === '' || !validatePhone(telephone.value.trim())) {
            showError('merror', 'Please enter a valid Phone Number (7-15 digits with country code).');
            isValid = false;
        }
        if (url.value.trim() === '') {
            showError('wuerror', 'Please enter Website URL.');
            isValid = false;
        }
        if (planType.value.trim() === '') {
            showError('perror', 'Please select a Plan Type.');
            isValid = false;
        }
        if (address.value.trim() === '') {
            showError('aerror', 'Please enter an Address.');
            isValid = false;
        }
        if (!terms.checked) {
            showError('terror', 'You must agree to the Terms and Conditions.');
            isValid = false;
        }

        return isValid;
    }

    function showError(id, msg) {
        const el = document.getElementById(id);
        el.textContent = msg;
        el.classList.remove('d-none');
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

