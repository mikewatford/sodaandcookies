<?php
/**
 * FAQ list built from numbered custom fields: faq1-question / faq1-answer … faq12.
 * Empty pairs are skipped, so adding a question is just filling in the next field.
 *
 * @package sodaandcookies
 */

$sc_items = array();
for ( $sc_n = 1; $sc_n <= 12; $sc_n++ ) {
	$sc_q = sc_field( "faq{$sc_n}-question" );
	$sc_a = sc_field( "faq{$sc_n}-answer" );
	if ( $sc_q && $sc_a ) {
		$sc_items[] = array( $sc_q, $sc_a );
	}
}
if ( ! $sc_items ) {
	return;
}
?>
<section class="faq" aria-labelledby="faq-title">
	<h2 id="faq-title" class="display">Frequently Asked Questions</h2>
	<?php foreach ( $sc_items as $sc_item ) : ?>
		<details class="faq__item">
			<summary><?php echo esc_html( wp_strip_all_tags( $sc_item[0] ) ); ?></summary>
			<div class="faq__answer"><?php echo wp_kses_post( wpautop( $sc_item[1] ) ); ?></div>
		</details>
	<?php endforeach; ?>
</section>
<?php
// FAQPage structured data, so answers can show in search.
$sc_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $item ) {
			return array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $item[0] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $item[1] ),
				),
			);
		},
		$sc_items
	),
);
echo '<script type="application/ld+json">' . wp_json_encode( $sc_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
