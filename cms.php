<?php
variables([
	'link-to-node-home' => sectionIs('wellbeing') || sectionIs('books'), //TODO: one of
	'link-to-sub-node-home' => true,
	'phone' => '+91-9884087860',
	'whatsapp' => '919884087860',
	'email' => 'zvmworld@gmail.com',
	'social-separator' => 'newline', //-with-hr
	socialBuilder::variableName => socialBuilder::create()
		->addLinkedIn('in/saify-saraiya', 'Saify Saraiya')
		->addHR()
		->getItems(main::defaultSocial()),
]);

function after_file() {
	echo getCodeSnippet('cta-or-engage', CORESNIPPET);
}
