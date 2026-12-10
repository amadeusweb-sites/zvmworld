<?php
variables([
	'link-to-node-home' => sectionIs('wellbeing') || sectionIs('books'), //TODO: one of
	'link-to-sub-node-home' => true,
	'phone' => '+91-9884087860',
	'whatsapp' => '919884087860',
	'email' => 'saify-saraiya@gmail.com',
	socialBuilder::variableName => socialBuilder::create()
		->addLinkedIn('in/saify-saraiya', 'Saify Saraiya')
		->addHR()
		->append(socialBuilder::default())
		->getItems(),
]);

function after_file() {
	echo getCodeSnippet('cta-or-engage', CORESNIPPET);
}
