<?php
/**
 * Contenu rédigé des fiches destination, à partir de l'ancien site (tools/data/legacy/destinations/).
 *
 * Consommé par tools/fill-destination-content.php, qui ne remplit que ce qui est vide.
 * Relecture : docs/contenu-ia/.
 *
 * Clés par destination (slug du nouveau site) :
 *   meta        champs de la fiche, posés seulement s'ils sont vides
 *   meta_fix    corrections ciblées : [ champ => [ ancienne valeur exacte, nouvelle valeur ] ]
 *   blocks      attributs par bloc, posés seulement s'ils sont absents
 *     destination-gallery.photos   sources : chemin relatif à ADAPTOURS_MEDIA_DIR ou URL
 *     itinerary                    false = bloc retiré s'il n'a aucune étape remplie
 *     itinerary.steps / section-practical.cards   posés seulement si aucun enfant n'est rempli
 *     destinations-suggestions.suggestions        slugs de destinations
 */

if ( ! defined( 'ABSPATH' ) ) {
	return array();
}

return array(

	'grece-crete' => array(
		'meta'     => array(
			'accroche_manuscrite' => 'une île de contrastes',
		),
		'blocks'   => array(
			'section-map'              => array(
				'title_accent'     => 'Héraklion',
				'description'      => 'Environ 3 heures de vol depuis Paris pour rejoindre la plus grande île de Grèce.',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1668366.346165948!2d23.790782292202326!3d35.2431175173361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x149b03d7c58fb783%3A0xbb32941128619998!2zQ3LDqHRlLCBHcsOoY2U!5e0!3m2!1sfr!2sfr!4v1494001651720',
			),
			'section-accessibility'    => array(
				'intro'              => 'Villa, hôtel-club en bord de mer ou appartement avec piscine accessible : nous choisissons avec vous un hébergement adapté, puis nous organisons sur place vos déplacements, votre matériel et l’aide dont vous avez besoin.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements adaptés',
				'card_1_description' => 'Villa, hôtel-club en bord de mer ou appartement avec piscine accessible, selon vos envies.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicules adaptés',
				'card_2_description' => 'Pour vos transferts comme pour vos excursions, avec ou sans chauffeur.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Aide à la personne',
				'card_3_description' => 'Un auxiliaire de vie ou un infirmier peut intervenir pendant le séjour, selon vos besoins.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Matériel et baignade',
				'card_4_description' => 'Réhausseur, fauteuil de douche, lève-personne ou scooter électrique en location. Piscines et plages à l’accès facilité.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2015/09/cre.jpg',
					'GRECE ET CRETE/CRETE/cree.webp',
					'GRECE ET CRETE/CRETE/silder-grece-crete.webp',
					'GRECE ET CRETE/CRETE/Seatrack-815x458.webp',
					'GRECE ET CRETE/CRETE/20191024_112429.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Héraklion', 'Le palais de Knossos, berceau de la mythologie grecque, et l’animation d’une capitale vivante.' ),
					array( 'La Chanée', 'Son port vénitien, ses ruelles romantiques et l’ambiance de ses marchés.' ),
					array( 'Les plages', 'De Balos à Elafonissi, des plages aux eaux cristallines équipées pour les fauteuils roulants, dans des paysages de carte postale.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : la Grèce fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Grèce.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de plus qu’en France, toute l’année.' ),
					array( 'vol', 'Vol', 'Environ 3 heures de vol depuis Paris. L’île compte deux grands aéroports, Héraklion et La Chanée.' ),
					array( 'monnaie', 'Monnaie', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & saveurs', 'On y parle grec. À table : agneau rôti, porc fumé, fromage staka et vins locaux, à découvrir aussi chez les potiers et artisans de l’île.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'malte', 'chypre', 'italie-sicile' ),
			),
		),
	),

	'albanie'     => array(
		'meta'   => array(
			'accroche_manuscrite' => 'entre mer et montagnes',
		),
		'blocks' => array(
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2015/01/Tirana-Albanie.jpg',
					'ALBANIE/Tirana-scaled.webp',
					'https://www.adaptours.fr/wp-content/uploads/2015/01/tirana-1.jpg',
					'ALBANIE/20230509_123922-scaled.webp',
					'ALBANIE/20230508_111213-scaled.webp',
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'grece-crete', 'italie', 'malte' ),
			),
		),
	),

	'espagne'          => array(
		'meta'   => array( 'accroche_manuscrite' => 'tapas et siesta' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'l’Andalousie',
				'description'      => 'Temps de vol moyen 1h30',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12544718.150018858!2d-12.710702607030361!3d39.85910839095948!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xc42e3783261bc8b%3A0xa6ec2c940768a3ec!2sEspagne!5e0!3m2!1sfr!2sfr!4v1494072260274',
			),
			'section-accessibility'    => array(
				'intro'              => 'Hôtels, résidences et appartements entièrement accessibles à Séville, dans la région d’Alicante et sur la Costa del Sol, avec des plages aménagées pour les fauteuils roulants.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements accessibles',
				'card_1_description' => 'Hôtels, résidences et appartements sélectionnés à Séville, autour d’Alicante et sur la Costa del Sol.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Plages aménagées',
				'card_2_description' => 'Autour de Malaga, balades en bord de mer et plages équipées de rampes d’accès et de fauteuils adaptés.',
				'card_3_icon'        => 'confort',
				'card_3_title'       => 'Matériel sur place',
				'card_3_description' => 'Lits médicalisés, fauteuils de douche et lève-personnes.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Aide à la personne',
				'card_4_description' => 'Auxiliaires de vie ou infirmiers, selon vos besoins.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ESPAGNE/ANDALOUSIE/Séville.webp',
					'ESPAGNE/ANDALOUSIE/cathedral-5043132_1920.webp',
					'ESPAGNE/ANDALOUSIE/Alicante-50794.webp',
					'ESPAGNE/ANDALOUSIE/El-Pleamar-promenade1.webp',
					'ESPAGNE/ANDALOUSIE/IMG_2056.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Séville', 'L’ombre de ses ruelles étroites, ses monuments majestueux comme la Cathédrale ou l’Alcazar, et le charme des spectacles de flamenco.' ),
					array( 'Grenade', 'L’Alhambra, merveille architecturale au pied des montagnes de la Sierra Nevada.' ),
					array( 'Cordoue', 'L’ancienne Médina et la fameuse Mosquée-Cathédrale.' ),
					array( 'Malaga', 'Ses plages, ses musées renommés (Picasso, Centre Pompidou) et sa douceur de vivre.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : l’Espagne fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Espagne.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : l’Espagne vit à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 1h30 de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol. En Andalousie, le temps ralentit : tapas dans les bars du quartier et sieste après une matinée d’excursions.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'espagne-barcelone', 'iles-baleares', 'portugal-madere' ),
			),
		),
	),

	'espagne-barcelone' => array(
		'meta'   => array( 'accroche_manuscrite' => 'bienvenida a España' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Barcelone',
				'description'      => 'Temps de vol moyen 1h30',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d179886.500320919!2d2.0714334974292723!3d41.38409189111619!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12a49816718e30e5%3A0x44b0fb3d4f47660a!2sBarcelone%2C%20Espagne!5e0!3m2!1sfr!2sfr!4v1700838149857!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Dans le centre de Barcelone, les rues sont pourvues de rampes et les trottoirs sont larges. Les bus sont tous accessibles, 91 % des lignes de métro sont équipées d’ascenseurs et les taxis adaptés complètent l’offre.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Se déplacer en ville',
				'card_1_description' => 'Bus tous accessibles, métro équipé d’ascenseurs, taxis adaptés : la ville se découvre facilement en fauteuil.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Plages accessibles',
				'card_2_description' => 'À quelques centaines de mètres du centre, accessibles en bus, et nombreuses à Salou sur la Costa Daurada.',
				'card_3_icon'        => 'confort',
				'card_3_title'       => 'Un hôtel tout équipé à Salou',
				'card_3_description' => 'À 500 mètres de la plage : chambres doubles ou triples avec douche à l’italienne et barres d’appui, piscine accessible, jacuzzi, spa et fitness.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Soins et matériel',
				'card_4_description' => 'Lit médicalisé, fauteuil de douche, lève-personne, auxiliaire de vie ou infirmiers.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/sagrada-familia-552084_1920.webp',
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/BCN-Arc-de-Triomphe-2048x1536.webp',
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/plage-3-rotated.webp',
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/Teleferic-Montjuic-BCN-scaled.webp',
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/20170409_142136.webp',
					'ESPAGNE/CATALOGNE - BARCELONE ET SALOU/bcn-4-rotated.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Le cœur de la ville', 'Du quartier Gotico au Born, une excursion privée guidée en français, sur des itinéraires parfaitement accessibles en fauteuil, entre histoire et street art.' ),
					array( 'Le Camp Nou', 'Un immanquable pour les amoureux du FC Barcelone : musée du Barça avec audioguide en français, visite virtuelle et salle immersive à 360°.' ),
					array( 'Salou et PortAventura', 'Station balnéaire de la Costa Daurada aux eaux calmes, à 110 km de Barcelone, avec le parc PortAventura World et Ferrari Land, dont de nombreuses attractions sont adaptées.' ),
					array( 'Tarragone', 'Ses ruines, son amphithéâtre romain et sa nécropole témoignent de son riche passé.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : l’Espagne fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Espagne.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : l’Espagne vit à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 1h30 de vol depuis Paris. Barcelone est à 150 km au sud de la frontière française.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol et catalan. Une ville dynamique, festive et chaleureuse, où la plupart des musées, parcs et monuments sont accessibles.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'espagne', 'iles-baleares', 'italie' ),
			),
		),
	),

	'iles-baleares'    => array(
		'meta'   => array( 'accroche_manuscrite' => 'une destination d’exception' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Majorque',
				'description'      => 'Temps de vol moyen 2h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d786859.1132626676!2d2.351186129141621!3d39.612151484195365!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1297b8766606c129%3A0xb7eb9bff02d2ecc0!2sMajorque!5e0!3m2!1sfr!2sfr!4v1493990766513',
			),
			'section-accessibility'    => array(
				'intro'              => 'Majorque est une destination exemplaire en matière d’accessibilité. Nos hébergements à Magaluf, Santa Ponsa, Cala Bona et Sacoma Playa offrent tout le confort nécessaire pour un séjour sans contrainte.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hôtels et villas adaptés',
				'card_1_description' => 'Chambres spacieuses, salles de bain avec douches accessibles, piscines adaptées et chauffées.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Accès à la plage',
				'card_2_description' => 'Promenades aménagées en bord de mer, rampes d’accès en saison et Tiralo pour une baignade sécurisée.',
				'card_3_icon'        => 'transport',
				'card_3_title'       => 'Véhicules adaptés',
				'card_3_description' => 'Avec ou sans chauffeur, pour vos déplacements et vos excursions.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Matériel et assistance',
				'card_4_description' => 'Fauteuils manuels ou électriques, lits médicalisés, réhausseurs en location. Auxiliaires de vie et infirmiers sur demande.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ESPAGNE/BALEARES/orig-majorque-parfums-secrets-03.webp',
					'ESPAGNE/BALEARES/IMG_2460.webp',
					'ESPAGNE/BALEARES/baleares.webp',
					'ESPAGNE/BALEARES/20220913_145124-scaled.webp',
					'ESPAGNE/BALEARES/20220913_171235-scaled.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Palma', 'Sa cathédrale La Seu et ses ruelles empreintes d’histoire, à découvrir grâce à un plan de ville adapté qui évite les obstacles.' ),
					array( 'Valldemossa et Deià', 'Des villages au charme unique, qui ont inspiré de nombreux artistes au fil des siècles.' ),
					array( 'Les criques et les plages', 'Près de 40 % de l’île est protégé : eaux limpides, criques de renommée mondiale et plages aménagées et accessibles.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : l’Espagne fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Espagne.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : les Baléares vivent à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 2 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol et catalan. Toute l’année, l’île vibre au rythme de festivals, concerts et expositions.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'iles-canaries', 'malte', 'italie-sicile' ),
			),
		),
	),

	'iles-canaries'    => array(
		'meta'   => array( 'accroche_manuscrite' => 'l’archipel de l’accessibilité' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'les Canaries',
				'description'      => 'Temps de vol moyen 4h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3592985.335275269!2d-18.097654255249264!3d28.426053110967466!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xc41aa86ef755363%3A0x10340f3be4bc8c0!2s%C3%8Eles+Canaries%2C+Espagne!5e0!3m2!1sfr!2sfr!4v1494000612116',
			),
			'section-accessibility'    => array(
				'intro'              => 'Avec plus de 40 plages adaptées et des infrastructures largement modernisées, les Canaries figurent parmi les régions d’Europe les plus accessibles aux personnes en fauteuil roulant : rampes, fauteuils de bain flottants (Tiralo) et caillebotis sur le sable.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicules adaptés',
				'card_1_description' => 'Avec ou sans chauffeur, pour explorer les îles.',
				'card_2_icon'        => 'accompagnement',
				'card_2_title'       => 'Aide à la personne',
				'card_2_description' => 'Auxiliaires de vie, infirmiers ou kinésithérapeutes.',
				'card_3_icon'        => 'confort',
				'card_3_title'       => 'Matériel en location',
				'card_3_description' => 'Fauteuils manuels et électriques, lits médicalisés, réhausseurs, et plus encore.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Baignade et plongée',
				'card_4_description' => 'Piscines chauffées à 32 °C, et plongée adaptée avec des instructeurs qualifiés à Tenerife et Lanzarote.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ESPAGNE/CANARIES/20170327_130149.webp',
					'ESPAGNE/CANARIES/20170328_114314.webp',
					'ESPAGNE/CANARIES/IMG_9213.webp',
					'ESPAGNE/CANARIES/IMG_9210.webp',
					'ESPAGNE/CANARIES/IMG_9436.webp',
					'ESPAGNE/CANARIES/IMG_9117.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Les différentes îles',
				'steps'   => array(
					array( 'Tenerife', 'La plus grande des Canaries : plages dorées accessibles comme Playa de las Americas, 14 kilomètres de promenades côtières adaptées et le volcan Teide.' ),
					array( 'Lanzarote', 'Un musée à ciel ouvert : paysages volcaniques, plages de sable noir, grottes de Jameos del Agua et plages accessibles comme Playa Blanca.' ),
					array( 'Gran Canaria', 'Les dunes dorées de Maspalomas, des montagnes verdoyantes et Las Palmas, capitale cosmopolite.' ),
					array( 'Fuerteventura', 'L’île sauvage des Canaries, avec ses plages immaculées qui s’étendent à perte de vue, comme à Corralejo.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : les Canaries font partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Espagne.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de moins qu’en France, toute l’année.' ),
					array( 'vol', 'Vol & escale', 'Environ 4 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol. Au-delà des infrastructures, un véritable esprit inclusif anime l’archipel.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'iles-baleares', 'portugal-madere', 'malte' ),
			),
		),
	),

	'italie'           => array(
		'meta'   => array( 'accroche_manuscrite' => 'en fauteuil, c’est possible' ),
		'blocks' => array(
			'section-map'              => array(
				'description'      => 'Temps de vol moyen 2h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1485469.489950713!2d9.905094955853585!3d43.34967604703256!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12d42b531080347b%3A0xbac6c3ba5b2059ab!2sToscane%2C+Italie!5e0!3m2!1sfr!2sfr!4v1507123800637',
			),
			'section-accessibility'    => array(
				'intro'              => 'Nous vous proposons Rome et la Toscane, avec des hébergements accessibles en hôtels ou en résidences.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements accessibles',
				'card_1_description' => 'Hôtels ou résidences à Rome et en Toscane.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Matériel sur place',
				'card_2_description' => 'Lit médicalisé, fauteuil de douche et lève-personnes.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Aide à la personne',
				'card_3_description' => 'Auxiliaire de vie ou infirmiers, selon vos besoins.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ITALIE + SICILE/ITALIE CONTINENTALE/Rome-trevi_fountain-1500x850.webp',
					'ITALIE + SICILE/ITALIE CONTINENTALE/florence_0.webp',
					'ITALIE + SICILE/ITALIE CONTINENTALE/toscane-1920x536.webp',
					'ITALIE + SICILE/ITALIE CONTINENTALE/rome.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Rome', 'Une cité d’art héritière de plus de trois mille ans d’histoire, autour de ses plus beaux monuments comme le Colisée.' ),
					array( 'Florence', 'La ville phare de la Toscane et sa cathédrale Santa Maria del Fiore.' ),
					array( 'La Toscane', 'Ses paysages et son patrimoine artistique en font l’héroïne incontestée du panorama touristique mondial.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : l’Italie fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Italie.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : l’Italie vit à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 2 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle italien. Le climat est tempéré, avec de fortes variations d’une région à l’autre.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'italie-sicile', 'malte', 'grece-crete' ),
			),
		),
	),

	'italie-sicile'    => array(
		'meta'   => array( 'accroche_manuscrite' => 'entre merveilles et accessibilité' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'la Sicile',
				'description'      => 'Temps de vol moyen 2h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3257266.5550186206!2d11.545198956094367!3d37.130714297960324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13106268d05359b3%3A0x10b042967b67d50!2sSicile%2C+Italie!5e0!3m2!1sfr!2sfr!4v1524474186821',
			),
			'section-accessibility'    => array(
				'intro'              => 'Hébergements parfaitement accessibles à Palerme, Marsala, Catane, Sciacca et Ragusa, excursions en véhicule adapté : la Sicile se découvre dans le confort, quel que soit votre niveau de mobilité.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements accessibles',
				'card_1_description' => 'À Palerme, Marsala, Catane, Sciacca ou Ragusa.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Excursions adaptées',
				'card_2_description' => 'Syracuse, Noto ou les gorges de l’Etna en véhicule adapté.',
				'card_3_icon'        => 'confort',
				'card_3_title'       => 'Matériel sur place',
				'card_3_description' => 'Fauteuils de douche, lits médicalisés et lève-personne.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Piscines et plages',
				'card_4_description' => 'Des piscines et des plages aménagées.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ITALIE + SICILE/SICILE/SIC.webp',
					'ITALIE + SICILE/SICILE/MARSALA-veduta-panoramica.webp',
					'ITALIE + SICILE/SICILE/sicile-.webp',
					'ITALIE + SICILE/SICILE/44.webp',
					'ITALIE + SICILE/SICILE/Capture-d’écran-2017-10-26-à-11.29.23.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Palerme', 'Capitale animée de la Sicile, célèbre pour ses marchés colorés et sa cathédrale imposante.' ),
					array( 'Catane et l’Etna', 'Ville portuaire au pied du volcan. Pour une vue imprenable, offrez-vous un survol de l’Etna en hélicoptère.' ),
					array( 'Ragusa', 'Un joyau baroque classé au patrimoine mondial de l’UNESCO.' ),
					array( 'Taormine et Modica', 'Des villages célèbres pour leur architecture et leurs délices culinaires.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : l’Italie fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable en Italie.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : la Sicile vit à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 2 heures de vol depuis Paris. Circuit combiné possible avec Malte, en ferry depuis Pozzallo jusqu’à La Valette en 1h45.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle italien. Marsala est réputée pour son vin doux, Sciacca pour ses spas thermaux et ses carnavals.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'malte', 'grece-crete', 'chypre' ),
			),
		),
	),

	'malte'            => array(
		'meta'   => array( 'accroche_manuscrite' => 'un archipel envoûtant' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'La Valette',
				'description'      => 'Temps de vol moyen 2h30',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d206727.37654169605!2d14.239939203248174!3d35.94415031577089!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x130e45281d8647c5%3A0xf582d86136be4239!2sMalte!5e0!3m2!1sfr!2sfr!4v1494074619415',
			),
			'section-accessibility'    => array(
				'intro'              => 'Parfaitement adaptées aux personnes à mobilité réduite, Malte et Gozo marient tradition, modernité et accessibilité, avec un climat doux toute l’année.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres accessibles',
				'card_1_description' => 'Sanitaires adaptés, avec barres d’appui et douche à l’italienne.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Matériel en location',
				'card_2_description' => 'Fauteuils roulants électriques ou manuels, lève-personne, lits médicalisés.',
				'card_3_icon'        => 'transport',
				'card_3_title'       => 'Véhicules adaptés',
				'card_3_description' => 'Avec ou sans chauffeur, pour vos transferts et vos visites.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Guides francophones',
				'card_4_description' => 'Disponibles sur demande pour vous accompagner dans vos découvertes.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'MALTE + GOZO/tourisme-à-malte-2.webp',
					'MALTE + GOZO/l.webp',
					'MALTE + GOZO/Malte-Avril-2010-072.webp',
					'MALTE + GOZO/Malte-3-033.webp',
					'MALTE + GOZO/P1110119.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'La Valette', 'Capitale historique aux ruelles pittoresques, avec son front de mer accessible.' ),
					array( 'Sliema et St Julian’s', 'Une promenade parfaitement aménagée, idéale pour profiter de la vue sur la Méditerranée.' ),
					array( 'Mdina', 'Ses trésors architecturaux séduiront les amateurs de culture.' ),
					array( 'Gozo', 'Plus intime et préservée : plages isolées, villages charmants, balades en bateau vers les grottes marines et même un tour de l’île en quad.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : Malte fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable à Malte.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : Malte vit à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 2h30 de vol depuis Paris. Circuit combiné possible avec la Sicile, en ferry rapide de La Valette à Pozzallo.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle maltais et anglais. À découvrir aussi : les saveurs locales et la cuisine maltaise.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'italie-sicile', 'grece-crete', 'chypre' ),
			),
		),
	),

	'pays-bas'         => array(
		'meta'   => array( 'accroche_manuscrite' => 'Laten we gaan !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Amsterdam',
				'description'      => 'Temps de vol moyen 1h30',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2504543.1216767007!2d3.036579289411137!3d52.19172840513702!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c609c3db87e4bb%3A0xb3a175ceffbd0a9f!2sPays-Bas!5e0!3m2!1sfr!2sfr!4v1494078001734',
			),
			'section-accessibility'    => array(
				'intro'              => 'Aux Pays-Bas, l’accessibilité est une priorité : bus, trains, tramways et stations de métro offrent des rampes d’accès, et musées, sites touristiques et boutiques sont pensés pour tous.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements adaptés',
				'card_1_description' => 'Hôtels 3 ou 4 étoiles au cœur d’Amsterdam, ou hôtel rural au calme à 30 km de la ville, avec chambres spacieuses et sanitaires adaptés.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicules adaptés',
				'card_2_description' => 'Avec ou sans chauffeur, pour vos transferts et vos excursions.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins à la personne',
				'card_3_description' => 'Auxiliaires de vie et infirmiers.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Matériel en location',
				'card_4_description' => 'Fauteuils de douche, lits médicalisés et lève-personnes.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'PAYS BAS/pays-bas.webp',
					'PAYS BAS/70.webp',
					'PAYS BAS/81-1.webp',
					'PAYS BAS/79-1.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Amsterdam et ses canaux', 'À bord de bateaux-mouches accessibles ou à vélo adapté, entre le Rijksmuseum, les marchés colorés et les cafés.' ),
					array( 'Les villages traditionnels', 'De Rijp, joyau du XVIIe siècle, Alkmaar et son marché aux fromages, Volendam, les polders et les moulins à vent.' ),
					array( 'Le littoral et les dunes', 'Plages accessibles et stations balnéaires comme Egmond aan Zee, l’architecture Art nouveau de Haarlem et les réserves naturelles.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : les Pays-Bas font partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable aux Pays-Bas.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire : les Pays-Bas vivent à l’heure française.' ),
					array( 'vol', 'Vol & escale', 'Environ 1h30 de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle néerlandais et anglais. Excursions adaptées possibles avec un guide francophone.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'londres', 'jersey', 'espagne-barcelone' ),
			),
		),
	),

	'portugal-madere'  => array(
		'meta'   => array( 'accroche_manuscrite' => 'c’est le Portugal !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Madère',
				'description'      => 'Temps de vol moyen 2h30',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d429508.96090808895!2d-17.240785746897643!3d32.75143622113236!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xc5fe9a0f8f92eef%3A0xc77e56774ba5e6f!2sMad%C3%A8re%2C+Portugal!5e0!3m2!1sfr!2sfr!4v1494078860468',
			),
			'section-accessibility'    => array(
				'intro'              => 'Villas, appartements, hôtels ou résidences : nous proposons des hébergements accessibles dans toutes les régions du Portugal, sans oublier Madère.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements adaptés',
				'card_1_description' => 'Chambres accessibles avec douche de sol et barres d’appui, piscines accessibles souvent chauffées à 30 °, équipées d’une rampe ou d’un lève-personne.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicules adaptés',
				'card_2_description' => 'Avec ou sans chauffeur, pour vos transferts, vos excursions ou un autotour dans le Douro ou l’Alentejo.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Matériel et soins',
				'card_3_description' => 'Réhausseur, fauteuil de douche, matelas de prévention, scooter, fauteuils manuels et électriques, lève-personne, lit médicalisé. Auxiliaire de vie et infirmiers.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Plages et activités',
				'card_4_description' => 'Fauteuil de bain sur de nombreuses plages, bateaux et téléphériques accessibles à Porto et à Madère, montgolfière, saut en parachute, kayak.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'PORTUGAL + MADERE/1.webp',
					'PORTUGAL + MADERE/P_20160917_130857.webp',
					'PORTUGAL + MADERE/P_20160927_142814.webp',
					'PORTUGAL + MADERE/P_20160918_091631.webp',
					'PORTUGAL + MADERE/P_20160917_174107.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Madère', 'Prenez le temps de goûter à la douceur de l’île et de vous y balader, dans nos hôtels et résidences accessibles.' ),
					array( 'Lisbonne et Porto', 'Le temps d’un week-end, pour le fado, la morue et un verre de porto.' ),
					array( 'L’Algarve', 'En villa adaptée, parfois avec véhicule adapté à disposition, ou en hôtel accessible en bord de plage à Vilamoura, Albufeira, Portimão ou Lagos.' ),
					array( 'Le Douro et l’Alentejo', 'À découvrir en autotour avec un véhicule adapté, ou en excursion avec chauffeur.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : le Portugal fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable au Portugal.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de moins qu’en France, toute l’année.' ),
					array( 'vol', 'Vol & escale', 'Moins de 3 heures de vol direct, au départ d’une vingtaine de villes françaises.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
					array( 'langue', 'Langue & culture', 'On y parle portugais. Plus de 3 000 heures de soleil par an et 800 km de côtes.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'espagne', 'iles-canaries', 'iles-baleares' ),
			),
		),
	),

	'jersey'           => array(
		'meta'   => array( 'accroche_manuscrite' => 'l’île aux fleurs' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Jersey',
				'description'      => 'Environ 1h30 en ferry',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d333619.9401010079!2d-2.442043463197335!3d49.21183106159555!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x480c52a48c927533%3A0x519c23a30a1a6cc3!2sJersey!5e0!3m2!1sfr!2sfr!4v1723104058189!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Que vous traversiez avec votre propre véhicule ou que vous optiez pour une exploration guidée, tout est prévu pour rendre votre séjour simple et agréable.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Transferts adaptés',
				'card_1_description' => 'Véhicules accessibles avec chauffeur pour explorer l’île en toute sérénité.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Hébergements équipés',
				'card_2_description' => 'Chambres spacieuses, lits médicalisés, fauteuils de douche, lève-personne et piscines couvertes chauffées à 33 °C.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Activités accessibles',
				'card_3_description' => 'Balades en bateau, jardins botaniques, dégustation de vin chez les producteurs et shopping dans les rues accessibles de Saint-Hélier.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'ILE DE JERSEY/Paysage-1.webp',
					'ILE DE JERSEY/Jersey.webp',
					'ILE DE JERSEY/Paysage-2.webp',
					'ILE DE JERSEY/Plage.webp',
					'ILE DE JERSEY/Plage-rampe-e1723640698963.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Saint-Hélier', 'Une capitale chic, où boutiques et cafés se côtoient dans une ambiance élégante.' ),
					array( 'Plages et jardins', 'Plages dorées, jardins luxuriants et charmants villages : une mosaïque de paysages à couper le souffle.' ),
					array( 'L’esprit anglo-normand', 'Rouler à gauche sur les petites routes, un fish & chips dans un pub typique et des marchés débordant de fruits de mer frais.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Autorisation électronique de voyage (ETA, environ 20 £) à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Jersey ne fait pas partie de l’Union européenne : une assurance assistance est conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de moins qu’en France, toute l’année.' ),
					array( 'vol', 'Traversée', 'Environ 1h30 de ferry : Jersey est à seulement 20 kilomètres des côtes françaises.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est la livre sterling.' ),
					array( 'langue', 'Langue & culture', 'On y parle anglais. La plus grande des îles Anglo-Normandes mêle charme britannique et influences françaises.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'londres', 'pays-bas', 'corse' ),
			),
		),
	),

	'corse'            => array(
		'meta'   => array( 'accroche_manuscrite' => 'l’île de Beauté' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'la Corse',
				'description'      => 'En ferry depuis Marseille, Toulon ou Nice, ou en avion',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1513900.9132917176!2d7.926283178300715!3d42.17515264860649!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12d72403b09b0971%3A0xa88522ec71a1cb8d!2sCorse!5e0!3m2!1sfr!2sfr!4v1507023097892',
			),
			'section-accessibility'    => array(
				'intro'              => 'La Corse n’est pas la destination la plus facile pour les voyageurs à mobilité réduite, mais elle cache des trésors accessibles. Hôtels, appartements ou villas accessibles dans la région de Bastia, Porto-Vecchio, L’Île-Rousse ou Ajaccio.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Nos hébergements',
				'card_1_description' => 'Un hôtel 4 étoiles les pieds dans l’eau près de Bastia, des villas accessibles près de Porto-Vecchio, un hôtel 4 étoiles en bord de mer près d’Ajaccio.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Le voyage',
				'card_2_description' => 'Traversée en ferry avec votre véhicule et cabines adaptées, ou avion avec transferts aéroport-hôtel ou location de voiture.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Matériel sur place',
				'card_3_description' => 'Lit médicalisé ou électrique, fauteuil de douche et barres d’appui, lève-personnes.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Aide à la personne',
				'card_4_description' => 'Auxiliaires de vie disponibles sur demande.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'CORSE/corse4.webp',
					'CORSE/corse3.webp',
					'CORSE/IMG-20250917-WA0004.webp',
					'CORSE/SP-CORSE HOTEL.webp',
					'CORSE/bastia-corse-alentours-3-1.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Bastia', 'Un hôtel les pieds dans l’eau, parfait pour se détendre avec vue sur la Méditerranée.' ),
					array( 'Ajaccio', 'La ville impériale et ses alentours, depuis un hôtel en bord de mer.' ),
					array( 'La montagne en joëlette', 'Pour les amoureux de nature, des balades en joëlette au cœur d’une nature préservée.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Formalités', 'Aucune formalité : vous restez en France. Une pièce d’identité suffit pour le ferry ou l’avion.' ),
					array( 'sante', 'Santé', 'Vous restez en France : votre carte Vitale suffit.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage horaire.' ),
					array( 'vol', 'Ferry ou avion', 'Ferry au départ de Marseille, Toulon ou Nice avec votre véhicule et cabines adaptées, ou avion avec transfert jusqu’à l’hôtel.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme sur le continent.' ),
					array( 'langue', 'Langue & culture', 'On y parle français. Mer cristalline, falaises grandioses et maquis parfumé.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'iles-baleares', 'italie-sicile', 'malte' ),
			),
		),
	),

	'chypre'           => array(
		'meta'   => array( 'accroche_manuscrite' => 'entre orient et occident' ),
		'blocks' => array(
			'section-accessibility'    => array(
				'intro'              => 'À Larnaka et Paphos, des aménagements en bord de mer facilitent les déplacements en fauteuil : promenades larges, trottoirs aménagés, sites culturels et musées pour la plupart accessibles.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Une résidence à Polis',
				'card_1_description' => 'Ancien village de pêcheurs devenu station balnéaire : résidence entièrement accessible, sanitaires adaptés et piscine chauffée d’avril à octobre, équipée d’un bras de piscine.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Plage et mer',
				'card_2_description' => 'Rampe d’accès et fauteuil de baignade à la plage de Polis en saison, bateau accessible avec lève-personne, parachute ascensionnel et plongée adaptée.',
				'card_3_icon'        => 'transport',
				'card_3_title'       => 'Excursions',
				'card_3_description' => 'Véhicules adaptés avec ou sans chauffeur, et guide francophone suivant disponibilités.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Soins et matériel',
				'card_4_description' => 'Auxiliaire de vie ou infirmiers suivant disponibilités. Réhausseur, fauteuil de douche, lit médicalisé, matelas de prévention, scooters et fauteuils, lève-personnes.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'CHYPRE/chypre.webp',
					'CHYPRE/blue-lagoon-b.webp',
					'CHYPRE/6k71.webp',
					'CHYPRE/Chypre-accessible-3.webp',
				),
			),
			'itinerary'                => array(),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Carte d’identité ou passeport en cours de validité, sans visa : Chypre fait partie de l’Union européenne.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Pensez à votre carte européenne d’assurance maladie, valable à Chypre.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de plus qu’en France, toute l’année.' ),
					array( 'vol', 'Vol & escale', 'Environ 4 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en France : aucun change à prévoir.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'grece-crete', 'malte', 'italie-sicile' ),
			),
		),
	),

	'londres'          => array(
		'blocks' => array(
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'jersey', 'pays-bas', 'espagne-barcelone' ),
			),
		),
	),

	'afrique-du-sud'   => array(
		'meta'   => array( 'accroche_manuscrite' => 'safari adapté' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Johannesburg',
				'description'      => 'Temps de vol moyen 11h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7190175.985830916!2d21.7672144!3d-28.3640457!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1c34a689d9ee1251%3A0xe85d630c1fa4e8a0!2sAfrique+du+Sud!5e0!3m2!1sfr!2sfr!4v1484065749486',
			),
			'section-accessibility'    => array(
				'intro'              => 'Un safari adapté dans le parc Kruger et une réserve privée, avec des lodges accessibles et des transferts en véhicule adapté. Extension possible au Cap.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicules adaptés',
				'card_1_description' => 'Pour tous les transferts, de l’aéroport jusqu’au parc Kruger, et pour les excursions au Cap.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Lodges accessibles',
				'card_2_description' => '7 nuits en lodges accessibles en pension complète, et un hôtel accessible avec sanitaires adaptés au Cap.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Pendant le safari',
				'card_3_description' => 'Pas de possibilité d’équipement ni de soins sur place : merci de prévoir votre propre matériel (lève-personne, fauteuil de douche).',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Au Cap',
				'card_4_description' => 'Soins auxiliaire de vie ou infirmiers et fauteuil de douche.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'AFRIQUE DU SUD/04afriquedusud_tshukudu_game_lodge_001.webp',
					'AFRIQUE DU SUD/DSC_0145-scaled.webp',
					'AFRIQUE DU SUD/park_kruger_7567.webp',
					'AFRIQUE DU SUD/Capture-d’écran-2017-10-18-à-10.29.27.webp',
					'AFRIQUE DU SUD/AFRique-3.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'Le safari',
				'steps'   => array(
					array( 'Johannesburg', 'Vol direct depuis Paris (environ 10 heures) avec assistance aéroport, transfert en véhicule adapté et une nuit en hôtel accessible.' ),
					array( 'Le parc Kruger', 'Environ 5 heures de route en véhicule adapté, puis 7 nuits en lodges accessibles et 7 jours d’observation de la faune du parc national Kruger et d’une réserve privée.' ),
					array( 'Retour à Johannesburg', 'En véhicule adapté. À noter : le chauffeur-guide est anglophone, il est important de comprendre l’anglais pour profiter du séjour.' ),
					array( 'Extension au Cap', '4 ou 5 jours de plus : vol de 2 heures depuis Johannesburg, hôtel accessible et excursions en véhicule adapté à Table Mountain, au cap de Bonne-Espérance, chez les pingouins et les phoques, et dans un vignoble.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de plus qu’en France en hiver, aucun décalage en été.' ),
					array( 'vol', 'Vol & escale', 'Vol direct de Paris à Johannesburg, environ 10 heures. Retour direct depuis Le Cap à certaines dates, sinon via Johannesburg.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le rand.' ),
					array( 'langue', 'Langue & culture', 'On y parle anglais et afrikaans.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'kenya', 'senegal', 'maroc' ),
			),
		),
	),

	'kenya'            => array(
		'meta'   => array( 'accroche_manuscrite' => 'Jambo Jambo !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Nairobi',
				'description'      => 'Temps de vol moyen 8h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d3435255.9621627415!2d40.248250063985935!3d-0.742578196014336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2sfr!4v1639476803626!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Un pays accueillant et sûr, où nous organisons des safaris privatifs sur mesure, à la carte, avec des véhicules 4×4 adaptés et un chauffeur guide francophone. N’hésitez pas à nous contacter pour vérifier la faisabilité selon votre autonomie.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => '4×4 adaptés',
				'card_1_description' => 'Des Land Cruiser avec rampe manuelle, assez raide : vous n’y monterez pas seul, mais « Hakuna Matata », tout le monde est ici très aidant.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Hébergements accessibles',
				'card_2_description' => 'Il faut tout de même une certaine autonomie, et parfois de l’aide humaine, pour en profiter pleinement.',
				'card_3_icon'        => 'rythme',
				'card_3_title'       => 'À votre rythme',
				'card_3_description' => 'Leonard, votre chauffeur guide francophone, adapte l’emploi du temps à votre fatigue, à l’état des pistes et aux temps de route, « Pole Pole ».',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'KENYA/Kenya-safari-PMR-8.webp',
					'KENYA/Kenya-safari-PMR-7.webp',
					'KENYA/Kenya-safari-PMR-24.webp',
					'KENYA/Kenya-safari-PMR-22.webp',
					'KENYA/Kenya-safari-PMR-9-scaled.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'Le safari',
				'title'   => 'Deux itinéraires au choix',
				'steps'   => array(
					array( 'Safari découverte, 8 jours', '2 nuits à Nairobi, 2 nuits à Naivasha et 3 nuits au Masai Mara, en pension complète. Extension balnéaire possible sur l’île tanzanienne de Zanzibar.' ),
					array( 'Safari confirmé, 10 jours', '1 nuit à Nairobi, 3 nuits à Amboseli, 2 nuits à Tsavo Ouest et 3 nuits à Tsavo Est, en pension complète. Extension balnéaire possible à Diani, au sud de Mombasa.' ),
					array( 'Les animaux', 'Quasiment assuré de voir les « big five » : éléphants, girafes, gazelles, zèbres, gnous, lions, et peut-être guépards, léopards, hippopotames ou rhinocéros.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et autorisation électronique de voyage (eTA, environ 30 USD) à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin ou un centre de vaccinations internationales avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Deux heures de plus qu’en France en hiver, une heure en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 8 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le shilling kényan.' ),
					array( 'langue', 'Langue & culture', 'On y parle swahili et anglais. Ici, on prend le temps : « Pole Pole ».' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'afrique-du-sud', 'senegal', 'la-reunion' ),
			),
		),
	),

	'maroc'            => array(
		'meta'   => array( 'accroche_manuscrite' => 'le Maroc en fauteuil' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Marrakech',
				'description'      => 'Temps de vol moyen 3h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6950914.888075989!2d-11.579514175038243!3d31.71585646752486!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd0b88619651c58d%3A0xd9d39381c42cffc3!2sMaroc!5e0!3m2!1sfr!2sfr!4v1494074934990',
			),
			'section-accessibility'    => array(
				'intro'              => 'Du riad dans la médina de Marrakech à la chambre d’hôtes ou à l’hôtel 3 et 4 étoiles, nous proposons des hébergements accessibles à Marrakech, Essaouira et Agadir. Avec la disponibilité des gens sur place, vous découvrirez le Maroc sans difficulté.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres accessibles',
				'card_1_description' => 'Sanitaires adaptés avec douche de sol et barres d’appui, piscine accessible avec bras de piscine à Marrakech.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicule adapté',
				'card_2_description' => 'Avec chauffeur, pour les transferts et de nombreuses excursions à Essaouira et Marrakech.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins et matériel',
				'card_3_description' => 'Auxiliaire de vie, infirmiers, kinésithérapeute. Fauteuil de douche, lit médicalisé, fauteuils manuels et électriques, lève-personne en location.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Activités adaptées',
				'card_4_description' => 'Quad adapté et buggy Rhino à Marrakech, fauteuil Hippocampe à Agadir, balade en fauteuil sur la grande promenade du bord de mer.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'MAROC/essaouira.webp',
					'MAROC/66.webp',
					'MAROC/majorel-e1555313213454.webp',
					'MAROC/maroc.webp',
					'MAROC/20250209_125137.webp',
					'MAROC/C-2.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'Circuit possible',
				'steps'   => array(
					array( 'Marrakech, 4 nuits', 'Un riad familial à deux pas de la médina, et des excursions en véhicule adapté au jardin Majorelle, à la cascade d’Ouzoud ou dans la vallée de l’Ourika.' ),
					array( 'Agadir, 4 nuits', 'Détente dans une maison d’hôtes ou en hôtel club en bord de mer, le long d’une plage de sable fin de 9 km.' ),
					array( 'Essaouira, 4 nuits', 'Une petite résidence familiale avec piscine accessible, la visite d’artisans de l’huile d’argan, une sortie à dromadaire sur la plage et la médina classée à l’UNESCO.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Aucun décalage en hiver, une heure de moins qu’en France en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 3 heures de vol. Vol direct France-Marrakech à l’aller et Agadir-France au retour pour le circuit.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dirham marocain.' ),
					array( 'langue', 'Langue & culture', 'On y parle arabe et français. À Marrakech, la place Jemaa el-Fna se transforme en théâtre de plein air, entre conteurs, charmeurs de serpents et jongleurs.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'senegal', 'espagne', 'dubai' ),
			),
		),
	),

	'senegal'          => array(
		'meta'   => array( 'accroche_manuscrite' => 'dépaysement garanti' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Dakar',
				'description'      => 'Temps de vol moyen 5h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955625.991706656!2d-16.684569972628765!3d14.489510958787386!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xec172f5b3c5bb71%3A0x5a46a55099615940!2zU8OpbsOpZ2Fs!5e0!3m2!1sfr!2sfr!4v1494082277751',
			),
			'section-accessibility'    => array(
				'intro'              => 'Le Sénégal n’est pas à proprement parler une destination très accessible en fauteuil, mais vous reviendrez enchanté : la disponibilité des personnes sur place vous permettra de passer un séjour mémorable.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Une résidence au village',
				'card_1_description' => 'À 30 minutes du nouvel aéroport et à 30 km de Dakar, dans un village typique, avec un accueil familial. Plage à 800 mètres avec fauteuil de plage à disposition.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Minibus adaptés',
				'card_2_description' => 'Toutes les excursions se font en véhicule adapté « à l’africaine », avec rampe manuelle et chauffeur.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins et matériel',
				'card_3_description' => 'Auxiliaire de vie, lève-personne, fauteuil de douche et lit médicalisé.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'SENEGAL/20241109_125904-scaled.webp',
					'SENEGAL/20241111_145852-scaled.webp',
					'SENEGAL/20241112_173936-scaled.webp',
					'SENEGAL/20241109_132757-scaled.webp',
					'SENEGAL/sen.webp',
					'SENEGAL/Zebre-Senegal-e1729085647549.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'La réserve de Bandia', 'Une balade au cœur de la réserve pour regarder évoluer les animaux en totale liberté.' ),
					array( 'Dakar et l’île de Gorée', 'Un saut dans la capitale, puis la traversée vers l’île de Gorée.' ),
					array( 'Joal-Fadiouth', 'L’île et son cimetière mixte. En chemin, un verre ou un repas à Saly, en passant par Mbour.' ),
					array( 'Le lac Rose', 'Et ses environs.' ),
					array( 'Saint-Louis', 'En prolongation, là où le fleuve Sénégal se jette dans l’océan : hôtel accessible sur la langue de Barbarie, visite guidée de la ville et réserve ornithologique du Djoudj.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin ou un centre de vaccinations internationales avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Une heure de moins qu’en France en hiver, deux heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 5 heures de vol depuis l’Europe.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le franc CFA.' ),
					array( 'langue', 'Langue & culture', 'On y parle français et wolof. De décembre à mai, mer tiède, air frais balayé par les alizés et soleil éclatant.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'maroc', 'kenya', 'afrique-du-sud' ),
			),
		),
	),

	'la-reunion'       => array(
		'meta'   => array( 'accroche_manuscrite' => 'île tropicale' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'La Réunion',
				'description'      => 'Temps de vol moyen 11h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d238172.02554020664!2d55.3872217919908!3d-21.134964659620106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2178778110b8e43b%3A0x4a7f8e89ecdbeaf9!2sLa%20R%C3%A9union!5e0!3m2!1sfr!2sfr!4v1655992941284!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Du fait de son relief, La Réunion n’est pas la destination la plus accessible en fauteuil roulant, mais depuis quelques années des efforts sont faits. La plupart de nos hébergements se trouvent sur la côte Ouest, certains avec piscine accessible ou près d’une plage équipée d’un tapis et de tiralos.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicules adaptés',
				'card_1_description' => 'Avec rampe d’accès, avec ou sans chauffeur.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Matériel en location',
				'card_2_description' => 'Lits médicalisés, lève-personnes et fauteuils de douche.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins à la personne',
				'card_3_description' => 'Auxiliaire de vie et soins infirmiers.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Activités adaptées',
				'card_4_description' => 'Piscine accessible, baignade avec tiralo, plongée adaptée et vols en hélicoptère.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'REUNION/DSCN4014-scaled.webp',
					'REUNION/DSCN3974-scaled.webp',
					'REUNION/DSCN3905-scaled.webp',
					'REUNION/DSCN3984-scaled.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'La côte Ouest', 'Protégée des alizés, chaude et sèche, elle abrite l’essentiel des plages et des lagons, et des villes balnéaires animées comme Saint-Paul, Saint-Gilles-les-Bains ou Saint-Leu.' ),
					array( 'Le Sud et la côte Est', 'Plus sauvages et authentiques, et moins accessibles : de la ville de Saint-Pierre à l’Anse des Cascades, jusqu’à la route des laves.' ),
					array( 'Le cœur de l’île', 'Le Piton de la Fournaise, volcan encore actif, et les cirques de Salazie, Mafate et Cilaos, classés au patrimoine mondial de l’UNESCO.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Formalités', 'Aucune formalité : vous restez en France. Une pièce d’identité suffit.' ),
					array( 'sante', 'Santé', 'Vous restez en France : votre carte Vitale fonctionne comme en métropole.' ),
					array( 'decalage', 'Décalage horaire', 'Trois heures de plus qu’en métropole en hiver, deux heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 11 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en métropole.' ),
					array( 'langue', 'Langue & culture', 'On y parle français et créole. L’île se trouve dans l’océan Indien, à 800 km à l’est de Madagascar et à 200 km de l’île Maurice.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'martinique', 'guadeloupe', 'indonesie-bali' ),
			),
		),
	),

	'canada'           => array(
		'meta'   => array( 'accroche_manuscrite' => 'Envouaye donc !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Québec',
				'description'      => 'Temps de vol moyen 8h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d43688.6280032336!2d-71.22957081686125!3d46.813381244834446!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cb8968a05db8893%3A0x8fc52d63f0e83a03!2sVille+de+Qu%C3%A9bec%2C+QC%2C+Canada!5e0!3m2!1sfr!2sfr!4v1493999897726',
			),
			'section-accessibility'    => array(
				'intro'              => 'En toute saison, nous mettons en place un autotour avec location de véhicule adapté (conduite et rampe) depuis Montréal. Vous conduisez, nous réservons les hébergements accessibles pour la durée que vous souhaitez.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements validés',
				'card_1_description' => 'Des hébergements adaptés que nous avons validés à Montréal, à Québec et dans la région de Charlevoix.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Autotour',
				'card_2_description' => 'Vol avec assistance aéroport et transport du fauteuil, 7 jours de location de voiture classique ou adaptée, 7 nuits en chambre double accessible.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Groupes et matériel',
				'card_3_description' => 'Bus adaptés avec chauffeur pour les groupes, location de matériel médical à Montréal et Québec.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'CANADA/QUEBEC/Quebec.webp',
					'CANADA/QUEBEC/chateau-frontenac-handicap-1351278574.webp',
					'CANADA/QUEBEC/handicap-quebec.webp',
					'CANADA/QUEBEC/cayon-accessible-quebec-accessible-1351278607.webp',
				),
			),
			'itinerary'                => false,
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et autorisation de voyage électronique (AVE, environ 7 CAD) à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de moins qu’en France.' ),
					array( 'vol', 'Vol & escale', 'Environ 8 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dollar canadien.' ),
					array( 'langue', 'Langue & culture', 'Une vaste province francophone : Montréal, Québec, le fleuve Saint-Laurent, des parcs, des canyons et des lacs, la poutine, le sirop d’érable et la bière.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'toronto-et-niagara', 'new-york', 'floride' ),
			),
		),
	),

	'toronto-et-niagara' => array(
		'meta'   => array( 'accroche_manuscrite' => 'les chutes du Niagara' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Toronto',
				'description'      => 'Temps de vol moyen 8h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5444258.500019438!2d-82.05875314915265!3d48.219532460777785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89d4cb90d7c63ba5%3A0x323555502ab4c477!2sToronto%2C%20ON%2C%20Canada!5e0!3m2!1sfr!2sfr!4v1658409438850!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Des hébergements accessibles à Toronto, plus au nord au bord du lac Huron, et bien sûr à Niagara pour les chutes. Toutes les excursions se font en véhicule adapté.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicule adapté',
				'card_1_description' => 'Avec ou sans chauffeur, pour toutes les excursions.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Matériel en location',
				'card_2_description' => 'Lève-personne et siège de douche.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'CANADA/TORONTO ET NIAGARA/NIAGARA-FALLS.webp',
					'CANADA/TORONTO ET NIAGARA/NIAGARA-US-e1555318041420.webp',
					'CANADA/TORONTO ET NIAGARA/IMG-20220816-WA0006.webp',
					'CANADA/TORONTO ET NIAGARA/trompe-loeil-Toronto-e1555423448855.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Les chutes du Niagara', 'Pour les admirer de près, et même les survoler en hélicoptère.' ),
					array( 'Niagara-on-the-Lake', 'Un charmant village et ses vignobles : les Canadiens produisent du vin au sud du lac Ontario, à la même latitude que la Bourgogne.' ),
					array( 'Blue Mountains et Wasaga Beach', 'Une région à parcourir en véhicule adapté.' ),
					array( 'Croisière fluviale', 'Avec déjeuner, et un orchestre avant l’embarquement.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et autorisation de voyage électronique (AVE, environ 7 CAD) à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de moins qu’en France.' ),
					array( 'vol', 'Vol & escale', 'Environ 8 heures de vol depuis Paris. Combinable avec le Québec : Montréal n’est qu’à 550 km d’autoroute.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dollar canadien.' ),
					array( 'langue', 'Langue & culture', 'On y parle anglais. L’Ontario est la province la plus peuplée du Canada.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'canada', 'new-york', 'floride' ),
			),
		),
	),

	'new-york'         => array(
		'meta'   => array( 'accroche_manuscrite' => 'la Grosse Pomme' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'New York',
				'description'      => 'Temps de vol moyen 7h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d774291.7333082501!2d-74.53834606429913!3d40.70531098847863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew+York%2C+%C3%89tat+de+New+York%2C+%C3%89tats-Unis!5e0!3m2!1sfr!2sfr!4v1494076135493',
			),
			'section-accessibility'    => array(
				'intro'              => 'Visiter New York en fauteuil, c’est parfaitement faisable ! Nous vous logeons dans Manhattan, côté Midtown ou côté Broadway, près de l’Empire State Building ou de Central Park selon l’hébergement choisi.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres et suites adaptées',
				'card_1_description' => 'Salle de bain adaptée avec douche à l’italienne et barres d’appui.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Matériel installé',
				'card_2_description' => 'Selon vos besoins, nous organisons la location et l’installation de siège de douche, lit médicalisé et lève-personne.',
				'card_3_icon'        => 'transport',
				'card_3_title'       => 'Se déplacer',
				'card_3_description' => 'Oubliez le métro : optez pour un transfert en véhicule adapté ou un yellow cab avec rampe.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Un guide français',
				'card_4_description' => 'Un guide français expatrié pour une immersion authentique dans les quartiers.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'USA/NEW-YORK/image.webp',
					'USA/NEW-YORK/New-York-avec-Sabrina-Adaptours-4.webp',
					'USA/NEW-YORK/779.webp',
					'USA/NEW-YORK/81.webp',
					'USA/NEW-YORK/New-York-avec-Sabrina-Adaptours-5.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Les quartiers emblématiques', 'Soho, Lower East Side, Little Italy, Brooklyn ou Harlem, avec un guide français.' ),
					array( 'Les incontournables', 'L’Empire State Building, le Metropolitan Museum ou la statue de la Liberté.' ),
					array( 'Broadway et Times Square', 'Concerts et comédies musicales.' ),
					array( 'New York vu du ciel', 'Un survol de la ville en hélicoptère.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et autorisation de voyage ESTA à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Les soins sont très coûteux aux États-Unis : une assurance assistance est indispensable.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de moins qu’en France.' ),
					array( 'vol', 'Vol & escale', 'Environ 7 heures de vol depuis Paris. New York est aussi accessible en croisière transatlantique à bord du Queen Mary 2.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dollar américain.' ),
					array( 'langue', 'Langue & culture', 'On y parle anglais.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'floride', 'toronto-et-niagara', 'canada' ),
			),
		),
	),

	'floride'          => array(
		'meta'   => array( 'accroche_manuscrite' => 'sensations garanties' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Miami',
				'description'      => 'Temps de vol moyen 9h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7246431.1273448365!2d-88.30076378583833!3d27.52224777946017!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88c1766591562abf%3A0xf72e13d35bc74ed0!2sFloride%2C+%C3%89tats-Unis!5e0!3m2!1sfr!2sfr!4v1494073224930',
			),
			'section-accessibility'    => array(
				'intro'              => 'Miami, Fort Lauderdale, Orlando, Panama City, Tampa, Naples, les Everglades, les Keys : autant d’endroits parfaitement accessibles, magnifiques et variés. Nous vous concoctons un séjour à la carte selon vos besoins et vos envies.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicule adapté',
				'card_1_description' => 'Location de véhicule adapté pour circuler librement.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Hébergements et matériel',
				'card_2_description' => 'Hébergements parfaitement accessibles et matériel médical.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Baignade et plongée',
				'card_3_description' => 'Baignade en mer ou en piscine, plongée adaptée et baignade avec les dauphins.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'USA/MIAM ET LA FLORIDE/miami.webp',
					'USA/MIAM ET LA FLORIDE/P_20160124_121129.webp',
					'USA/MIAM ET LA FLORIDE/P_20160125_100541.webp',
					'USA/MIAM ET LA FLORIDE/P_20160118_173030.webp',
					'USA/MIAM ET LA FLORIDE/P_20160118_122254.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Les Everglades', 'Un tour d’airboat, solidement sanglé sur un bateau à fond plat propulsé par une hélice d’avion, pour observer alligators et oiseaux colorés.' ),
					array( 'La côte Ouest', 'Plus calme que Miami ou Palm Beach : plages de sable blanc, îles, musées, lamantins et dauphins. Notre partie préférée de la Floride.' ),
					array( 'Orlando', 'La ville des parcs à thèmes : Disney, Universal, SeaWorld, Legoland, et le Kennedy Space Center tout proche.' ),
					array( 'Nager avec les dauphins', 'Dans le golfe du Mexique, avec des stages de « delfinothérapie » dans le nord-ouest de la Floride.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et autorisation de voyage ESTA à obtenir avant le départ.' ),
					array( 'sante', 'Santé & vaccins', 'Aucun vaccin n’est obligatoire. Les soins sont très coûteux aux États-Unis : une assurance assistance est indispensable.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de moins qu’en France.' ),
					array( 'vol', 'Vol & escale', 'Environ 9 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dollar américain.' ),
					array( 'langue', 'Langue & culture', 'On y parle anglais et espagnol.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'new-york', 'mexique', 'republique-dominicaine' ),
			),
		),
	),

	'mexique'          => array(
		'meta'   => array( 'accroche_manuscrite' => 'Empiezan las vacaciones !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Cancún',
				'description'      => 'Temps de vol moyen 10h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15002229.148645232!2d-111.57401936052919!3d23.3645611427102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x84043a3b88685353%3A0xed64b4be6b099811!2sMexique!5e0!3m2!1sfr!2sfr!4v1494075417151',
			),
			'section-accessibility'    => array(
				'intro'              => 'Votre séjour accessible sur la côte Caraïbe, à l’est de la péninsule du Yucatán : plages de rêve de Cancún, Playa del Carmen et plus au sud Mahahual.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hôtels 4 ou 5 étoiles',
				'card_1_description' => 'À Cancún ou Playa del Carmen : grande suite adaptée avec douche à l’italienne et barres d’appui, accès direct à la plage et piscine accessible à Cancún.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicule adapté',
				'card_2_description' => 'Transferts et excursions en véhicule adapté, avec rampe manuelle.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Matériel installé',
				'card_3_description' => 'Fauteuil de douche, fauteuil de plage (Job), lit médicalisé et lève-personne manuel.',
				'card_4_icon'        => 'accompagnement',
				'card_4_title'       => 'Aide à la personne',
				'card_4_description' => 'Soins auxiliaires de vie possibles, en anglais ou en espagnol.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2017/05/74.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2017/05/73.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2017/05/mmm.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2021/07/Valladolid-scaled.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2021/07/20241028_151915-scaled.jpg',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'Excursions proposées',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Chichén Itzá et Valladolid', 'Le plus célèbre des sites historiques mayas, et la ville coloniale de Valladolid.' ),
					array( 'Cobá', 'Le site archéologique, puis une baignade dans un cenote avec un fauteuil Job.' ),
					array( 'Tulum', 'Un site maya au bord de la mer des Caraïbes.' ),
					array( 'Cozumel', 'Une journée sur l’île.' ),
					array( 'Sian Ka’an', 'Une réserve protégée.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de moins qu’en France en hiver, sept heures en été.' ),
					array( 'vol', 'Vol & escale', 'Vol direct depuis Paris ou Bruxelles pour Cancún, environ 10 heures.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le peso mexicain. Formule petit-déjeuner ou tout compris au choix à l’hôtel.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'republique-dominicaine', 'floride', 'martinique' ),
			),
		),
	),

	'guadeloupe'       => array(
		'meta'   => array( 'accroche_manuscrite' => 'la Riviera des Caraïbes' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'la Guadeloupe',
				'description'      => 'Temps de vol moyen 8h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d981091.505962466!2d-61.958938023598506!3d16.14889355493853!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c0e755a77287d51%3A0xecbe3e37b74a07ab!2sGuadeloupe!5e0!3m2!1sfr!2sfr!4v1507024338245',
			),
			'section-accessibility'    => array(
				'intro'              => 'Bungalows et hôtels 4 étoiles avec vue sur la mer, plages accessibles et fauteuils amphibies pour profiter pleinement des plaisirs aquatiques.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres accessibles',
				'card_1_description' => 'Avec lits médicalisés, fauteuils de douche et lève-personnes.',
				'card_2_icon'        => 'accompagnement',
				'card_2_title'       => 'Soins à la personne',
				'card_2_description' => 'Auxiliaires de vie et soins infirmiers.',
				'card_3_icon'        => 'accessibilite',
				'card_3_title'       => 'Activités inclusives',
				'card_3_description' => 'Plongée adaptée, baignade avec des équipements spécifiques et balades en joëlette.',
				'card_4_icon'        => 'transport',
				'card_4_title'       => 'Véhicules adaptés',
				'card_4_description' => 'Pour tous vos transferts.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'GUADELOUPE/gu.webp',
					'GUADELOUPE/guad.webp',
					'GUADELOUPE/6.webp',
					'GUADELOUPE/att.eDEw2tXcGGKFaehP_Zlodp_TOdPhnD9m4hPtSPdsfe0.webp',
					'GUADELOUPE/att.TMAMe76_BUwTiQLaaA2jrsCeBrktzlXB1CF8iTP1HHQ.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Grande-Terre', 'La partie la plus plate de l’île : anses sablonneuses dignes de cartes postales et stations balnéaires de Gosier à Saint-François, avec des plages accessibles.' ),
					array( 'Basse-Terre', 'Montagneuse et verdoyante : le parc national et ses cascades, des balades en joëlette et le massif de la Soufrière par des circuits adaptés.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Formalités', 'Aucune formalité : vous restez en France. Une pièce d’identité suffit.' ),
					array( 'sante', 'Santé', 'Vous restez en France : votre carte Vitale fonctionne comme en métropole.' ),
					array( 'decalage', 'Décalage horaire', 'Cinq heures de moins qu’en métropole en hiver, six heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 8 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en métropole.' ),
					array( 'langue', 'Langue & culture', 'On y parle français et créole. Un monde de couleurs et de saveurs.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'martinique', 'republique-dominicaine', 'la-reunion' ),
			),
		),
	),

	'martinique'       => array(
		'meta'   => array( 'accroche_manuscrite' => 'zouk et ti punch' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'la Martinique',
				'description'      => 'Temps de vol moyen 8h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d494129.62331071333!2d-61.29466534808215!3d14.63392124020427!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c6aa0f90066070d%3A0xe1001b1217afe7b0!2sMartinique!5e0!3m2!1sfr!2sfr!4v1507025866725',
			),
			'section-accessibility'    => array(
				'intro'              => 'Les hébergements accessibles que nous avons sélectionnés sont des hôtels 3 ou 4 étoiles aux Trois-Îlets ou au Vauclin.',
				'card_1_icon'        => 'transport',
				'card_1_title'       => 'Véhicules adaptés',
				'card_1_description' => 'Avec rampe d’accès, avec ou sans chauffeur.',
				'card_2_icon'        => 'confort',
				'card_2_title'       => 'Matériel en location',
				'card_2_description' => 'Lit médicalisé, lève-personnes et fauteuil de douche.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins à la personne',
				'card_3_description' => 'Auxiliaire de vie et infirmiers, suivant disponibilité.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Activités',
				'card_4_description' => 'Catamaran accessible à certaines périodes, plongée adaptée, buggy, fauteuil Hippocampe à la plage et sorties en bateau avec observation des dauphins.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'MARTINIQUE/ile-martinique-1024x538.webp',
					'MARTINIQUE/DIVERS_LE-MONT-PELE-DERRIERE-LES-NUAGES.webp',
					'MARTINIQUE/diamant-030-tifox-1.webp',
					'MARTINIQUE/PLAGE-PRIVEE-HOTEL.webp',
					'MARTINIQUE/WhatsApp Image 2026-05-07 at 10.35.67.webp',
					'MARTINIQUE/WhatsApp Image 2026-05-07 at 10.35.70.webp',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Le Sud', 'La région touristique par excellence : les plus belles plages, baies et anses, des maisons créoles en bois et des plantations de canne à sucre.' ),
					array( 'Le Nord', 'Plus montagneux, avec la montagne Pelée et les pitons du Carbet, forêts, rivières et cascades, bananeraies et plantations d’ananas. Peu de plages y sont accessibles.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Formalités', 'Aucune formalité : vous restez en France. Une pièce d’identité suffit.' ),
					array( 'sante', 'Santé', 'Vous restez en France : votre carte Vitale fonctionne comme en métropole.' ),
					array( 'decalage', 'Décalage horaire', 'Cinq heures de moins qu’en métropole en hiver, six heures en été.' ),
					array( 'vol', 'Vol & escale', 'Vol direct depuis Paris ou Nantes, environ 8 heures.' ),
					array( 'budget', 'Budget sur place', 'L’euro, comme en métropole.' ),
					array( 'langue', 'Langue & culture', 'On y parle français et créole. Entre 26 et 32 ° toute l’année, zouk, ti punch et poulet boucané.' ),
				),
			),
			'destinations-suggestions' => array(
				'suggestions' => array( 'guadeloupe', 'republique-dominicaine', 'la-reunion' ),
			),
		),
	),

	'indonesie-bali'   => array(
		'meta'   => array( 'accroche_manuscrite' => 'lointaine et dépaysante' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Bali',
				'description'      => 'Temps de vol moyen 15h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1010294.3645437125!2d114.50964974130264!3d-8.454336523416018!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd22f7520fca7d3%3A0x2872b62cc456cd84!2sBali!5e0!3m2!1sfr!2sfr!4v1525267031928',
			),
			'section-accessibility'    => array(
				'intro'              => 'À Sanur, nous proposons des villas avec piscine accessible, une charmante guesthouse ou une chambre double en formule hôtelière.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres accessibles',
				'card_1_description' => 'Sanitaires adaptés avec douche à l’italienne et barres d’appui.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicules adaptés',
				'card_2_description' => 'Avec chauffeur, pour les transferts et les visites, avec possibilité de guide francophone.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Aide à la personne',
				'card_3_description' => 'Auxiliaire de vie et infirmiers, et aidant pour pousser le fauteuil à la journée.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Matériel médical',
				'card_4_description' => 'Lit médicalisé, lève-personne et fauteuil de douche.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2018/05/bali-05-1024x576.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2021/02/rizieres.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2021/02/jukung.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2021/02/plage.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2018/06/20180516_081819.jpg',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Les temples', 'Un voyage personnalisé selon vos envies, avec la visite de temples.' ),
					array( 'La danse du feu', 'Un spectacle à ne pas manquer.' ),
					array( 'Volcans, rizières et bambous', 'La découverte des différents paysages de l’île.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport et visa à l’arrivée (VOA, environ 35 €).' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin ou un centre de vaccinations internationales avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Sept heures de plus qu’en France en hiver, six heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 15 heures de voyage : depuis la France, il n’y a que des vols avec correspondance.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est la roupie indonésienne.' ),
					array( 'langue', 'Langue & culture', 'On y parle indonésien et anglais. L’île se situe entre Java et Lombok, dans les petites îles de la Sonde.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'thailande', 'la-reunion', 'dubai' ),
			),
		),
	),

	'thailande'        => array(
		'meta'   => array( 'accroche_manuscrite' => 'Bangkok, Hua Hin !' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Bangkok',
				'description'      => 'Temps de vol moyen 11h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7961716.406742019!2d96.99273856689352!3d13.000172109848195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x304d8df747424db1%3A0x9ed72c880757e802!2sTha%C3%AFlande!5e0!3m2!1sfr!2sfr!4v1494082974567',
			),
			'section-accessibility'    => array(
				'intro'              => 'Des hébergements parfaitement accessibles à Bangkok, Chiang Mai, Hua Hin, Phuket et Khao Lak. À Bangkok, la foule et la circulation rendent parfois les déplacements en fauteuil difficiles, beaucoup moins dans les autres villes.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Chambres accessibles',
				'card_1_description' => 'Sanitaires adaptés avec douche de sol, fauteuil de douche et barres d’appui. Piscine et jacuzzi accessibles à Hua Hin.',
				'card_2_icon'        => 'transport',
				'card_2_title'       => 'Véhicules adaptés',
				'card_2_description' => 'Pour les transferts et les visites, dans toutes les villes.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins à la personne',
				'card_3_description' => 'Auxiliaire de vie et soins infirmiers.',
				'card_4_icon'        => 'accessibilite',
				'card_4_title'       => 'Matériel en location',
				'card_4_description' => 'Rehausseur, fauteuil de douche, lit médicalisé, matelas de prévention, scooters et fauteuils, lève-personnes. Fauteuil de plage à Hua Hin.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2017/02/phuket-tours.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2017/05/th.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2017/02/Hua-Hin-Thailand.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2017/05/13.jpg',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Bangkok', 'La capitale, dans le delta du fleuve Chao Phraya : temples, marchés et balades en bateau sur le fleuve.' ),
					array( 'Hua Hin', 'À 280 km au sud de Bangkok : port de pêche traditionnel, restaurants de fruits de mer et une plage de sable fin de 3 kilomètres, accessible avec tiralo.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport, sans visa pour un séjour touristique d’environ 30 jours.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin ou un centre de vaccinations internationales avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Six heures de plus qu’en France en hiver, cinq heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 11 heures de vol depuis Paris. Voyage combinable avec le Vietnam.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le baht.' ),
					array( 'langue', 'Langue & culture', 'On y parle thaï et anglais.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'indonesie-bali', 'dubai', 'la-reunion' ),
			),
		),
	),

	'dubai'            => array(
		'meta'   => array( 'accroche_manuscrite' => 'extravagance et exubérance' ),
		'blocks' => array(
			'section-map'              => array(
				'title_accent'     => 'Dubaï',
				'description'      => 'Temps de vol moyen 6h',
				'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231197.48773910638!2d55.10628174453331!3d25.120109335255464!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43496ad9c645%3A0xbde66e5084295162!2sDuba%C3%AF%20-%20%C3%89mirats%20arabes%20unis!5e0!3m2!1sfr!2sfr!4v1612266247749!5m2!1sfr!2sfr',
			),
			'section-accessibility'    => array(
				'intro'              => 'Très récente et sans aucun relief, la ville est plutôt bien accessible en fauteuil : bus, tram et métro sont accessibles, et on y trouve quelques taxis adaptés.',
				'card_1_icon'        => 'confort',
				'card_1_title'       => 'Hébergements accessibles',
				'card_1_description' => 'À Jumeirah Beach près de la Marina, à Downtown autour de Burj Khalifa et du Dubai Mall, en bord de plage à La Mer et sur The Palm.',
				'card_2_icon'        => 'accessibilite',
				'card_2_title'       => 'Matériel en location',
				'card_2_description' => 'Fauteuil électrique, siège de douche, lit médicalisé et lève-personne. À noter : il y a toujours de la moquette dans les chambres.',
				'card_3_icon'        => 'accompagnement',
				'card_3_title'       => 'Soins à la personne',
				'card_3_description' => 'Soins auxiliaires de vie ou infirmiers.',
			),
			'destination-gallery'      => array(
				'photos' => array(
					'https://www.adaptours.fr/wp-content/uploads/2019/12/Dubai-2.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2019/12/Dubai-tourisme-adaptours-1.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2019/12/mosque-yard-abu-dhabi-sheikh-zayed-mosquee.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2019/12/Dubai-tourisme-adaptours-3.jpg',
					'https://www.adaptours.fr/wp-content/uploads/2019/12/Dubai_voyages-adaptes-6.jpg',
				),
			),
			'itinerary'                => array(
				'eyebrow' => 'Que faire à Dubaï ?',
				'title'   => 'Nos incontournables',
				'steps'   => array(
					array( 'Burj Khalifa', 'Monter en 30 secondes au 124e étage, puis s’extasier devant une architecture extravagante.' ),
					array( 'Shopping et souks', 'Les centres commerciaux parmi les plus grands et les plus luxueux du monde, et les souks reconstitués de la vieille ville.' ),
					array( 'Le désert', 'Grimper sur les dunes en 4×4.' ),
					array( 'Abu Dhabi', 'À 150 km : la magnifique mosquée Cheikh Zayed, la Corniche, le Louvre ou le Ferrari World.' ),
				),
			),
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Attention aux températures, souvent supérieures à 40° entre juin et septembre. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Trois heures de plus qu’en France en hiver, deux heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 6 heures de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le dirham des Émirats.' ),
					array( 'langue', 'Langue & culture', 'On y parle arabe et anglais. Dubaï est l’un des sept émirats des Émirats arabes unis.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'maroc', 'thailande', 'indonesie-bali' ),
			),
		),
	),

	'republique-dominicaine' => array(
		'blocks' => array(
			'itinerary'                => false,
			'section-practical'        => array(
				'cards' => array(
					array( 'visa', 'Visa & formalités', 'Passeport en cours de validité, sans visa pour un séjour touristique.' ),
					array( 'sante', 'Santé & vaccins', 'Consultez votre médecin avant le départ. Une assurance assistance est vivement conseillée.' ),
					array( 'decalage', 'Décalage horaire', 'Cinq heures de moins qu’en France en hiver, six heures en été.' ),
					array( 'vol', 'Vol & escale', 'Environ 9h45 de vol depuis Paris.' ),
					array( 'budget', 'Budget sur place', 'La monnaie est le peso dominicain.' ),
					array( 'langue', 'Langue & culture', 'On y parle espagnol.' ),
				),
			),
			'destinations-suggestions' => array(
				'title_accent' => 'ces destinations.',
				'suggestions'  => array( 'guadeloupe', 'martinique', 'mexique' ),
			),
		),
	),
);
