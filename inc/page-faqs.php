<?php
/**
 * FAQ for every product and solution page: the ONE place to edit it.
 * The page (template-parts/faq.php) and the FAQPage schema in <head> both read this file.
 * Keyed by template file name. Each item: array( question, answer ). Answers may contain <a> links.
 */
$shopify = esc_url( za_url_by_template( 'products/template-shopify.php', '/shopify-woocommerce/' ) );

return array(
	// ---- Solution pages ----
	'template-d2c-ecommerce.php' => array(
		array( 'Can WhatsApp confirm COD orders automatically?', 'Yes. A confirmation message goes to the customer after they order, and unconfirmed COD orders are flagged for your team. See the <a href="' . $shopify . '">Shopify &amp; WooCommerce page</a> for how orders connect.' ),
		array( 'Can I recover abandoned carts on WhatsApp?', 'Yes. With a store integration, cart-recovery messages can be sent to customers who left without buying, using Meta-approved templates.' ),
		array( 'Can customers track their order on WhatsApp?', 'Yes. Order, shipping and delivery updates can be sent as template messages. Our team will confirm the setup for your store and courier.' ),
		array( 'Can I send offers without annoying customers?', 'Broadcasts go only to opted-in contacts, and you can segment by past orders or interest so offers stay relevant.' ),
		array( 'Does it work with my Shopify or WooCommerce store?', 'Yes. Connect your store to 11za, and COD confirmations, order updates and cart reminders go out automatically. <a href="' . $shopify . '">See how it works →</a>' ),
	),
	'template-education.php' => array(
		array( 'Can I send fee reminders and class notices to parents?', 'Yes. Broadcasts reach every opted-in contact, and you can segment by class or batch. Fee-due notices and class reminders use approved templates.' ),
		array( 'Can the chatbot answer admission questions?', 'Yes. The bot can share fee structure, course details and demo-class timings, and pass serious enquiries to a counsellor.' ),
		array( 'Can the bot hand over to a counsellor?', 'Yes. Chats move to the shared inbox with the full history, so the counsellor does not ask again.' ),
		array( 'Can I share brochures, timetables and recorded lessons?', 'Yes. Share PDFs, images and videos in chat and broadcasts.' ),
		array( 'Can several counsellors use one institute number?', 'Yes. Many team members reply from one number, with enquiries assigned to a person so none are missed.' ),
	),
	'template-healthcare.php' => array(
		array( 'Can patients book appointments without calling?', 'Yes. The appointment bot takes booking requests in chat and passes them to your team.' ),
		array( 'Can I send appointment and follow-up reminders?', 'Yes. Reminders and check-up follow-ups go out as approved template messages to patients who have opted in.' ),
		array( 'Is patient information kept private?', 'Yes. Chats run on Meta’s official WhatsApp Business API, and only the team members you give access to can see patient chats. Reminders go only to patients who have opted in.' ),
		array( 'Can reception and doctors share one number?', 'Yes. Your team replies from a shared inbox, and chats can be assigned to the right person.' ),
		array( 'Can patients send reports or prescriptions on chat?', 'Yes. Patients can share photos and PDFs in chat, and your team sees them in the inbox.' ),
	),
	'template-jewellery-retail.php' => array(
		array( 'Can I send photos of designs?', 'Yes. Share images, videos and catalogues in chat and broadcasts.' ),
		array( 'Can I tell customers about new collections and festive offers?', 'Yes. Broadcasts reach opted-in contacts with approved templates, and you can segment by interest, such as bridal or daily wear.' ),
		array( 'Can staff answer price and availability from one inbox?', 'Yes. Several team members reply from one number, so showroom and sales staff do not use personal phones.' ),
		array( 'Can I remind customers of birthdays, anniversaries or savings-scheme dues?', 'Yes. Reminder messages can be sent as templates to opted-in customers. Our team will help set up the lists.' ),
		array( 'Can I limit messages to interested customers?', 'Yes. Broadcasts go to opted-in contacts, and you can segment them by interest.' ),
	),
	'template-manufacturing-b2b.php' => array(
		array( 'Can IndiaMART enquiries come to WhatsApp?', 'Yes. This is a common setup. Our team will confirm the best way to connect it for you.' ),
		array( 'Can I message many dealers at once?', 'Yes. Broadcasts reach every opted-in contact, with segments for dealers or regions.' ),
		array( 'Can I share catalogues, price lists and spec sheets?', 'Yes. Send PDFs, images and videos in chat and broadcasts.' ),
		array( 'Can I assign each lead to a salesperson?', 'Yes. The shared inbox lets you assign each enquiry to a team member, so follow-ups are not missed.' ),
		array( 'Can I send order and dispatch updates to buyers?', 'Yes. Updates can be sent as approved template messages. Our team will confirm how to connect them to your system.' ),
	),
	'template-real-estate.php' => array(
		array( 'Can I send brochures and videos?', 'Yes. Share PDFs, images, videos and location pins in chat.' ),
		array( 'Can leads from ads and portals come in automatically?', 'Yes. Facebook leads and many portals connect through integrations such as Pabbly or webhooks. Our team will confirm the best setup for yours.' ),
		array( 'Can I confirm and remind site visits on WhatsApp?', 'Yes. Visit slots can be offered in chat, and reminders go out as approved templates before the visit.' ),
		array( 'Can my sales team share one number?', 'Yes. Several team members reply from one number, with each lead assigned so nothing is missed.' ),
		array( 'Can I tell past enquiries about new inventory?', 'Yes. Broadcasts reach opted-in contacts, and you can segment by project or budget.' ),
	),
	'template-restaurants.php' => array(
		array( 'Can guests order food on WhatsApp?', 'Yes. Order and booking flows can be built in the chatbot. Book a demo to see an example for restaurants.' ),
		array( 'Can guests book a table in chat?', 'Yes. The bot takes booking requests and your team confirms them from the inbox. Reminders can go out before the booking.' ),
		array( 'Can the bot share my menu?', 'Yes. The bot can send the menu as images or a PDF, plus timings and location.' ),
		array( 'Can I send offers to past guests?', 'Yes. Broadcasts reach opted-in contacts with approved message templates.' ),
		array( 'Can I ask guests for feedback after a visit?', 'Yes. A thank-you and feedback message can go to guests after their visit. Replies land in your inbox.' ),
	),
	'template-travel.php' => array(
		array( 'Can I share PDFs and photos of packages?', 'Yes. Send PDFs, images and videos in chat.' ),
		array( 'Can I send itineraries and quotes?', 'Yes. Itineraries and quotes can be shared as PDFs in chat, and your team can follow up from the shared inbox.' ),
		array( 'Can I send payment links?', 'Yes. Share payment links in chat, including through Razorpay.' ),
		array( 'Can I send departure and pick-up reminders?', 'Yes. Reminders and pick-up details go to travellers as approved template messages.' ),
		array( 'Can several team members handle custom requests on one number?', 'Yes. Team members reply from the shared inbox, and the bot answers common questions first.' ),
	),

	// ---- Product pages ----
	'template-ai-calls.php' => array(
		array( 'What does the AI voice agent do on a call?', 'It calls a new lead within seconds, asks the qualifying questions you set, and books a visit or demo when the lead is ready. Your team does not have to dial first.' ),
		array( 'What do we get once the call ends?', 'A summary of the call is added to your shared inbox. If a visit or demo was booked, the lead also gets a WhatsApp confirmation, and your team continues from the summary.' ),
		array( 'Is AI Calls available to everyone yet?', 'Not yet. AI Calls is new and in early access. Book a demo and our team will confirm availability and details for your business.' ),
	),
	'template-analytics.php' => array(
		array( 'What can I track in 11za Analytics?', 'Team member response times, reply-pending chats, unresponsive customers, undelivered messages and broadcast results, filtered by team member and date.' ),
		array( 'Can I export reports?', 'Yes. Click any metric card to export the customer list behind that number.' ),
		array( 'How do I find chats that are waiting too long for a reply?', 'Check the Reply Pending card, filter by team member, then follow up or reassign in one click.' ),
	),
	'template-broadcasts.php' => array(
		array( 'Why do broadcasts need approved templates?', 'WhatsApp requires a Meta-approved template for any message your business starts. Once a template is approved, you can send it to your customer list.' ),
		array( 'How many messages can I send per second?', 'Up to 80 messages a second. Your account starts at 250 and the limit rises gradually depending on your account\'s health.' ),
		array( 'Who pays for WhatsApp message charges?', 'Meta bills WhatsApp conversation charges separately from your 11za plan, at Meta\'s rates. The pricing page lists our plans and gives an estimate of campaign cost.' ),
		array( 'Will my number get blocked if I send bulk broadcasts?', 'Not by itself. Meta lowers your messaging limit if many people block or report you, so message only opted-in customers. 11za shows your account health.' ),
		array( 'Can I send WhatsApp broadcasts to customers who haven\'t saved my number?', 'Yes. With the WhatsApp Business API, you can message any opted-in customer, even if they haven\'t saved your number.' ),
	),
	'template-chatbot.php' => array(
		array( 'Can I build a chatbot without any coding?', 'Yes. The flow builder is no-code, so your team can create and edit flows visually.' ),
		array( 'What happens when a customer needs a real person?', 'The chat moves to the shared inbox. Your team member sees the full history and can reply right away.' ),
		array( 'Will the chatbot reply outside working hours?', 'Yes. It answers instantly at any hour, handles common questions and collects details, then passes the chat to your team when a person is needed.' ),
	),
	'template-mobile-app.php' => array(
		array( 'Where can I download the 11za app?', 'The 11za app is free on Google Play and the App Store.' ),
		array( 'Can I use the same 11za account on mobile and web?', 'Yes. Use your existing 11za login. Chats, notes and assignments stay in sync across app and web.' ),
		array( 'Will I get notified when a new chat comes in?', 'Yes. You get push notifications for new messages and chats assigned to you.' ),
	),
	'template-shopify.php' => array(
		array( 'Does this work for both Shopify and WooCommerce?', 'Yes. 11za supports store automations for both Shopify and WooCommerce.' ),
		array( 'How does COD confirmation work?', 'When a COD order is placed, the customer gets a WhatsApp message with Confirm Order and Cancel Order buttons. You can check their intent before you ship.' ),
		array( 'Do order updates and review requests go out automatically?', 'Yes. Customers get an order confirmation with a View Order button, and a later review request with a rating button, without your team sending anything by hand.' ),
	),
	'template-team-inbox.php' => array(
		array( 'Can multiple team members use the same WhatsApp number?', 'Yes. Your whole team works from one shared inbox on a single WhatsApp number. Everyone can reply, assign chats and see the full conversation history, without sharing a phone or a login. Up to 10 team members are included free. You can add more team members for an extra fee.' ),
		array( 'How do I make sure every chat has an owner?', 'Assign conversations to team members, or let them auto-assign to the right person. Each chat then has a clear owner.' ),
		array( 'Can my team reply from their phones?', 'Yes. The 11za app on Android and iPhone gives them the same shared inbox on the go.' ),
	),
	'template-whatsapp-api-setup.php' => array(
		array( 'How is the WhatsApp Business API different from the WhatsApp Business app?', 'It is Meta\'s official WhatsApp for businesses. Many team members can use one number, you can send broadcasts at scale, run chatbots and connect other software.' ),
		array( 'Can I keep my current business number?', 'In most cases, yes. The number moves to the API, so it can no longer be used in the regular WhatsApp app. Our team walks you through the switch.' ),
		array( 'Can you help me get the blue tick?', 'Yes. We help you apply for the blue tick, the verified badge that shows customers your business is official. Meta makes the final decision, and terms and conditions apply.' ),
	),
	// ---- Other pages ----
	'template-integrations.php' => array(
		array( 'Is the 11za API documentation public?', 'Yes. The 11za API documentation is public. <a href="https://documenter.getpostman.com/view/18616888/2s93m1ZPvX" target="_blank" rel="noopener noreferrer">View API Documentation &rarr;</a>' ),
		array( 'Can I connect my CRM to 11za?', 'Yes, through a ready integration, Pabbly, or webhooks and the 11za API. Book a demo and we\'ll suggest the best setup.' ),
		array( 'Do I need a developer to set up integrations?', 'No. Shopify, WooCommerce, Razorpay and Shiprocket connect from your 11za dashboard. Only custom API integrations need a developer.' ),
	),
);
