<?php

/* ============================================================================
	Sub-Block Field Factories
============================================================================ */

/** Media sub-block fields (identical structure left/right, only align differs). */
function pwMulticolumnMediaFields(?string $alignMedia, ?array $alignOptions = null): array {
	return [
		'mediaAlignment' => [
			'type'          => 'pwalign',
			'align'         => $alignMedia,
			'default'       => $alignMedia,
			'alignOptions'  => $alignOptions,
			'alwaysVisible' => true,
		],
		'mediaType'   => ['extends' => 'pagewizard/fields/media-type'],
		'mediaSize'   => ['extends' => 'pagewizard/fields/media-size'],
		'mediaRadius' => ['extends' => 'pagewizard/fields/media-radius'],
		'radiusTopLeft'     => ['extends' => 'pagewizard/fields/toggle', 'label' => 'pw.field.radius-top-left',     'when' => ['mediaRadius' => 'custom']],
		'radiusTopRight'    => ['extends' => 'pagewizard/fields/toggle', 'label' => 'pw.field.radius-top-right',    'when' => ['mediaRadius' => 'custom']],
		'radiusBottomLeft'  => ['extends' => 'pagewizard/fields/toggle', 'label' => 'pw.field.radius-bottom-left',  'when' => ['mediaRadius' => 'custom']],
		'radiusBottomRight' => ['extends' => 'pagewizard/fields/toggle', 'label' => 'pw.field.radius-bottom-right', 'when' => ['mediaRadius' => 'custom']],
		'image'       => ['extends' => 'pagewizard/fields/image',        'uploads' => 'pwImage', 'query' => 'page.images.template("pwImage")', 'when' => ['mediaType' => 'image']],
		'slideshow'   => ['extends' => 'pagewizard/fields/images',       'uploads' => 'pwImage', 'query' => 'page.images.template("pwImage")', 'when' => ['mediaType' => 'slideshow']],
		'videoSource' => ['extends' => 'pagewizard/fields/video-source', 'when' => ['mediaType' => 'video']],
		'videoUrl'    => ['extends' => 'pagewizard/fields/video-url',    'when' => ['mediaType' => 'video', 'videoSource' => 'external']],
		'video'       => ['extends' => 'pagewizard/fields/video',        'uploads' => 'pwVideo', 'query' => 'page.files.template("pwVideo")', 'when' => ['mediaType' => 'video', 'videoSource' => 'internal']],
	];
}

/** The media sub-block's effects (tab "Effects"): appear for all types; hover,
 * caption, motion for an image, the camera move for a slideshow. Never
 * required (older sub-blocks have none: no effect). */
function pwMulticolumnMediaEffects(array $fields): array {
	$effect = fn (string $name, array $options, array $show = []) => array_merge([
		'label'   => 'pw.' . $name,
		'type'    => 'toggles',
		'default' => $fields[$name . '-mediaeffects'] ?? $options[0],
		'width'   => '1/2',
		'options' => array_map(fn ($option) => ['value' => $option, 'text' => ['*' => 'pw.' . $name . '.' . $option]], $options),
	], $show);
	return [
		'headlineEffects'       => ['extends' => 'pagewizard/headlines/effects'],
		'effectAppear'          => $effect('effect-appear', ['none', 'fade', 'focus', 'reveal']),
		'effectHover'           => $effect('effect-hover', ['none', 'zoom', 'gray', 'tilt'], ['unless' => ['mediaType' => ['slideshow', 'video']]]),
		'effectCaption'         => $effect('effect-caption', ['off', 'on'], ['unless' => ['mediaType' => ['slideshow', 'video']]]),
		'effectLightbox'        => $effect('effect-lightbox', ['fade', 'grow'], ['unless' => ['mediaType' => ['slideshow', 'video']]]),
		'effectMotion'          => $effect('effect-motion', ['none', 'kenburns', 'parallax'], ['when' => ['mediaType' => 'image']]),
		'effectMotionSlideshow' => array_merge($effect('effect-motion', ['none', 'kenburns'], ['when' => ['mediaType' => 'slideshow']]), ['default' => ($fields['effect-motion-mediaeffects'] ?? 'none') === 'kenburns' ? 'kenburns' : 'none']),
	];
}

/** Left/right side blueprints share structure — build them from one factory. */
$sub = function (string $side) {
	return [
		'headline' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			return [
				'name'   => 'kirbyblock-multicolumn.sub.headline',
				'icon'   => 'title',
				'fields' => [
					'heading' => [
						'extends'      => 'pagewizard/fields/heading',
						'align'        => $fields['align-headline-' . $side] ?? $fields['align-headline'] ?? null,
						'level'        => $fields['level-headline-' . $side] ?? $fields['level-headline'] ?? null,
						'size'         => $fields['size-headline-'  . $side] ?? $fields['size-headline']  ?? null,
						'sizeOptions'  => $fieldOptions['headline']['sizes'] ?? null,
						'alignOptions' => $fieldOptions['headline']['align'] ?? null,
						'levelOptions' => $fieldOptions['headline']['level'] ?? null,
						'textbackground'        => $fields['textbackground-headline-' . $side] ?? $fields['textbackground-headline'] ?? null,
						'textbackgroundOptions' => $fieldOptions['headline']['textbackground'] ?? null,
						'flourish'              => $fields['flourish-headline-' . $side] ?? $fields['flourish-headline'] ?? null,
						'flourishOptions'       => $fieldOptions['headline']['flourish'] ?? null,
					],
				],
			];
		},
		'text' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$settings     = $config['content'];
			$fields       = $config['fields'];
			$editor       = $config['editor'];
			$fieldOptions = $config['field-options'];
			$textSettings = ['editor' => $settings['text'] ?? ['writer']];
			$field = pwEditor::contentField($editor['text'] ?? [], $textSettings);
			$field['align']        = $fields['align-text-' . $side] ?? $fields['align-text'] ?? null;
			$field['size']         = $fields['size-text-'  . $side] ?? $fields['size-text']  ?? null;
			$field['alignOptions'] = $fieldOptions['text']['align']  ?? null;
			$field['sizeOptions']  = $fieldOptions['text']['sizes']  ?? null;
			$field['defaultMode']  = $fields['mode-text-' . $side]   ?? $fields['mode-text'] ?? null;
			return ['name' => 'kirbyblock-text.name', 'icon' => 'text', 'fields' => ['editor' => $field]];
		},
		'quote' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			return [
				'name'   => 'kirbyblock-quote.name',
				'icon'   => 'quote',
				'fields' => [
					'quote'  => [
						'extends'      => 'pagewizard/fields/quote',
						'align'        => $fields['align-quote-' . $side] ?? $fields['align-quote'] ?? null,
						'size'         => $fields['size-quote-'  . $side] ?? $fields['size-quote'] ?? null,
						'sizeOptions'  => $fieldOptions['quote']['sizes'] ?? null,
						'alignOptions' => $fieldOptions['quote']['align'] ?? null,
					],
					'author' => ['extends' => 'pagewizard/fields/author', 'align' => $fields['align-author-' . $side] ?? $fields['align-author'] ?? null],
				],
			];
		},
		'media' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			return [
				'name'   => 'kirbyblock-media.name',
				'icon'   => 'images',
				// its content, and its effects (as the media block's; start
				// values: Project Wizard › Multicolumn › Start values › Content)
				'tabs'   => [
					'content' => [
						'label'  => 'pw.tab.content',
						'fields' => pwMulticolumnMediaFields($fields['align-media-' . $side] ?? $fields['align-media'] ?? null, $fieldOptions['media']['align'] ?? null),
					],
					'effects' => [
						'label'  => 'pw.tab.effects',
						'fields' => pwMulticolumnMediaEffects($fields),
					],
				],
			];
		},
		'tagline' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			return [
				'name'   => 'kirbyblock-multicolumn.sub.tagline',
				'icon'   => 'tag',
				'fields' => [
					'tagline' => [
						'extends'      => 'pagewizard/fields/tagline',
						'align'        => $fields['align-tagline-' . $side] ?? $fields['align-tagline'] ?? null,
						'alignOptions' => $fieldOptions['tagline']['align'] ?? null,
						// its line above it: form and style per tagline (like every block's tagline)
						...pwConfig::taglineLeadlineFields($fields, $fieldOptions),
					],
				],
			];
		},
		'list' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			$alignOptions = array_map(fn($v) => ['value' => $v, 'icon' => 'text-' . $v, 'text' => ''], $fieldOptions['list']['align'] ?? ['left', 'center', 'right']);
			return [
				'name'   => 'kirbyblock-multicolumn.sub.list',
				'icon'   => 'menu',
				'fields' => [
					'items' => [
						'label'  => 'pw.field.list.items',
						'type'   => 'structure',
						'fields' => [
							'text' => [
								'label' => 'pw.field.list.item',
								'type'  => 'text',
							],
						],
					],
					'listStyle' => [
						'type'    => 'toggles',
						'label'   => 'pw.field.list.style',
						'default' => $fields['style-list-' . $side] ?? $fields['style-list'] ?? 'bullet',
						'options' => array_map(fn($v) => [
							'value' => $v,
							'icon'  => ['bullet' => 'list-bullet', 'ordered' => 'list-numbers', 'none' => 'cancel'][$v] ?? 'circle',
							'text'  => t('pw.field.list.style.' . $v, ucfirst($v)),
						], $fieldOptions['list']['style'] ?? ['bullet', 'ordered', 'none']),
						'width'   => '1/2',
					],
					'listAlignment' => [
						'type'    => 'toggles',
						'label'   => 'pw.field.position-horizontal.label',
						'labels'  => false,
						'default' => $fields['align-list-' . $side] ?? $fields['align-list'] ?? 'left',
						'options' => $alignOptions,
						'width'   => '1/2',
					],
					'listSize' => [
						'type'    => 'toggles',
						'label'   => 'pw.field.list.size',
						'default' => $fields['size-list-' . $side] ?? $fields['size-list'] ?? 'normal',
						'options' => array_map(fn($v) => [
							'value' => $v,
							// (the texts' steps, named apart from the headings')
							'text'  => t('pw.option.text-' . $v, $v),
						], $fieldOptions['list']['sizes'] ?? ['normal', 'lg', 'xl', '2xl', '3xl']),
					],
				],
			];
		},
		'button' => function () use ($side) {
			$config       = pwConfig::load('pwmulticolumn');
			$fields       = $config['fields'];
			$fieldOptions = $config['field-options'];
			$alignOptions = array_map(fn($v) => ['value' => $v, 'icon' => 'text-' . $v, 'text' => ''], $fieldOptions['button']['align'] ?? ['left', 'center', 'right']);
			return [
				'name'   => 'pw.field.button',
				'icon'   => 'url',
				'fields' => [
					'headlineLink'    => ['extends' => 'pagewizard/headlines/link'],
					'linkType'        => ['extends' => 'pagewizard/fields/link-type'],
					'linkInternal'    => ['extends' => 'pagewizard/fields/link-internal', 'when' => ['linkType' => false]],
					'linkExternal'    => ['extends' => 'pagewizard/fields/link-external', 'when' => ['linkType' => true]],
					'linkTarget'      => ['extends' => 'pagewizard/fields/link-target',   'when' => ['linkType' => true]],
					'linkRel'         => ['extends' => 'pagewizard/fields/link-rel',      'when' => ['linkType' => true, 'linkTarget' => true]],
					'linkText'        => ['extends' => 'pagewizard/fields/link-text',     'width' => '3/4'],
					'iconPosition' => [
						'label'   => 'pw.field.button.icon',
						'help'    => 'pw.field.button.icon.help',
						'type'    => 'toggles',
						'labels'  => false,
						'options' => [
							['value' => 'left',  'icon' => 'text-left'],
							['value' => 'right', 'icon' => 'text-right'],
						],
						'width'   => '1/4',
					],
					'iconLeft' => [
						'label' => 'pw.field.button.icon.search',
						'type'  => 'pwicon',
						'when'  => ['iconPosition' => 'left'],
					],
					'iconRight' => [
						'label' => 'pw.field.button.icon.search',
						'type'  => 'pwicon',
						'when'  => ['iconPosition' => 'right'],
					],
					'buttonAlignment' => [
						'type'    => 'toggles',
						'label'   => 'pw.field.position-horizontal.label',
						'labels'  => false,
						'default' => $fields['align-button-' . $side] ?? $fields['align-button'] ?? 'left',
						'options' => $alignOptions,
					],
					'ariaLabel'       => ['extends' => 'pagewizard/fields/link-aria-label'],
					'ariaDescribedby' => ['extends' => 'pagewizard/fields/link-aria-describedby'],
				],
			];
		},
	];
};

$left  = $sub('left');
$right = $sub('right');

/* ============================================================================
	Distribution helper (identical breakpoints, only label/help differs)
============================================================================ */

$distributionField = fn(string $breakpoint, $default) => [
	'extends' => 'pagewizard/fields/distribution',
	'default' => $default,
];

return [

	/* ============================================================================
		Main Block
	============================================================================ */

	'blocks/pwmulticolumn' => pwBlueprint::main('pwmulticolumn', function ($cfg) use ($distributionField) {
		$defaults    = $cfg['defaults'];
		$baseBlocks  = $cfg['content']['column-blocks'];
		$blocksLeft  = array_map(fn($b) => $b . 'left',  $baseBlocks);
		$blocksRight = array_map(fn($b) => $b . 'right', $baseBlocks);

		return [
			'name' => 'kirbyblock-multicolumn.name',
			'icon' => 'layout-columns',
			// multicolumn has a two-column content layout of its own — no
			// standard headlineContent header, no tagline/heading/editor/buttons.
			'noContentHeader' => true,
			'contentFields' => [
				// each column's heading with its vertical position on the right
				'leftPositionVertical' => [
					'extends' => 'pagewizard/fields/position-vertical',
					'type'    => 'pwheadtoggles',
					'label'   => 'pw.headline.multicolumn.left',
					// (no help: the icons speak for themselves)
					'help'    => null,
					'default' => $defaults['multicolumn-left']
				],
				'rightPositionVertical' => [
					'extends' => 'pagewizard/fields/position-vertical',
					'type'    => 'pwheadtoggles',
					'label'   => 'pw.headline.multicolumn.right',
					// (no help: the icons speak for themselves)
					'help'    => null,
					// (next to the left one: without Kirby's space above a heading)
					'class'   => 'patch',
					'default' => $defaults['multicolumn-right']
				],
				'blocksLeft' => [
					'type'      => 'blocks',
					'label'     => 'pw.field.blocks',
					'width'     => '1/2',
					'fieldsets' => $blocksLeft,
				],
				'blocksRight' => [
					'type'      => 'blocks',
					'label'     => 'pw.field.blocks',
					'width'     => '1/2',
					'fieldsets' => $blocksRight,
				],
			],
			'layoutExtras' => [
				'headlineDistribution' => ['extends' => 'pagewizard/headlines/distribution'],
				'distributionSm'       => $distributionField('sm', $defaults['columns-sm']),
				'distributionMd'       => $distributionField('md', $defaults['columns-md']),
				'distributionLg'       => $distributionField('lg', $defaults['columns-lg']),
				'distributionXl'       => $distributionField('xl', $defaults['columns-xl']),
			],
		];
	}),

	/* ============================================================================
		Sub-Blocks — Left Column
	============================================================================ */

	'blocks/multicolumnheadlineleft' => $left['headline'],
	'blocks/multicolumntextleft'     => $left['text'],
	'blocks/multicolumnlistleft'     => $left['list'],
	'blocks/multicolumnquoteleft'    => $left['quote'],
	'blocks/multicolumnmedialeft'    => $left['media'],
	'blocks/multicolumntaglineleft'  => $left['tagline'],
	'blocks/multicolumnbuttonleft'   => $left['button'],

	/* ============================================================================
		Sub-Blocks — Right Column
	============================================================================ */

	'blocks/multicolumnheadlineright' => $right['headline'],
	'blocks/multicolumntextright'     => $right['text'],
	'blocks/multicolumnlistright'     => $right['list'],
	'blocks/multicolumnquoteright'    => $right['quote'],
	'blocks/multicolumnmediaright'    => $right['media'],
	'blocks/multicolumntaglineright'  => $right['tagline'],
	'blocks/multicolumnbuttonright'   => $right['button'],
];
