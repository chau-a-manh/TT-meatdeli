<?php

/**
 * Template Tags
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

function meatdeli_get_svg_icon($name)
{
  $value = '';

  switch ($name):
    case 'chevron-left':
      $value = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>';
      break;

    case 'chevron-right':
      $value = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>';
      break;

    case 'chevron-down':
      $value = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="1.5"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg>';
      break;

    case 'arrow-down':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M16 15l-4 4" /><path d="M8 15l4 4" /></svg>';
      break;

    case 'arrow-right':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
					<g clip-path="url(#clip0_61_1581)">
						<path d="M5 12.5H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M15 16.5L19 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M15 8.5L19 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</g>
					<defs>
						<clipPath id="clip0_61_1581">
						<rect width="24" height="24" fill="white" transform="translate(0 0.5)"/>
						</clipPath>
					</defs>
					</svg>';
      break;
    case 'arrow-left':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
					<g clip-path="url(#clip0_61_1575)">
						<path d="M19 12.5H5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M9 16.5L5 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M9 8.5L5 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</g>
					<defs>
						<clipPath id="clip0_61_1575">
						<rect width="24" height="24" fill="white" transform="matrix(-1 0 0 1 24 0.5)"/>
						</clipPath>
					</defs>
					</svg>
						';
      break;
    case 'arrow-up':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-up"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M18 11l-6 -6" /><path d="M6 11l6 -6" /></svg>';
      break;

    case 'menu-close':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>';
      break;
    case 'menu':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M3 12H21" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M3 6H21" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M3 18H21" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				</svg>';
      break;
    case 'facebook':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-brand-facebook"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 2a1 1 0 0 1 .993 .883l.007 .117v4a1 1 0 0 1 -.883 .993l-.117 .007h-3v1h3a1 1 0 0 1 .991 1.131l-.02 .112l-1 4a1 1 0 0 1 -.858 .75l-.113 .007h-2v6a1 1 0 0 1 -.883 .993l-.117 .007h-4a1 1 0 0 1 -.993 -.883l-.007 -.117v-6h-2a1 1 0 0 1 -.993 -.883l-.007 -.117v-4a1 1 0 0 1 .883 -.993l.117 -.007h2v-1a6 6 0 0 1 5.775 -5.996l.225 -.004h3z" /></svg>';
      break;
    case 'instagram':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-instagram"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 8a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M16.5 7.5v.01" /></svg>';
      break;
    case 'youtube':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-brand-youtube"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 3a5 5 0 0 1 5 5v8a5 5 0 0 1 -5 5h-12a5 5 0 0 1 -5 -5v-8a5 5 0 0 1 5 -5zm-9 6v6a1 1 0 0 0 1.514 .857l5 -3a1 1 0 0 0 0 -1.714l-5 -3a1 1 0 0 0 -1.514 .857z" /></svg>';
      break;
    case 'location':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="20pt" height="20pt" version="1.1" viewBox="0 0 100 100">
        <g>
          <path d="m76.25 50c0 1.3594-0.097656 2.7266-0.27344 4.0703 0.046876-0.34375 0.097657-0.69531 0.13672-1.0352-0.35938 2.6172-1.0547 5.1758-2.0703 7.6094 0.125-0.3125 0.26562-0.625 0.39062-0.9375-1.0234 2.4141-2.3516 4.6875-3.9531 6.7656 0.20312-0.26562 0.41016-0.52734 0.61719-0.78906-1.5742 2.0234-3.3906 3.8359-5.4219 5.4219 0.26562-0.20312 0.52734-0.41016 0.78906-0.61719-2.0781 1.6016-4.3438 2.9297-6.7656 3.9531 0.3125-0.125 0.625-0.26562 0.9375-0.39062-2.4414 1.0156-4.9922 1.7109-7.6094 2.0703 0.34375-0.046875 0.69531-0.097656 1.0352-0.13672-2.7031 0.35938-5.4375 0.35938-8.1445 0 0.34375 0.046875 0.69531 0.097656 1.0352 0.13672-2.6172-0.35938-5.1758-1.0547-7.6094-2.0703 0.3125 0.125 0.625 0.26562 0.9375 0.39062-2.4141-1.0234-4.6875-2.3516-6.7656-3.9531 0.26562 0.20312 0.52734 0.41016 0.78906 0.61719-2.0234-1.5742-3.8359-3.3906-5.4219-5.4219 0.20313 0.26562 0.41016 0.52734 0.61719 0.78906-1.6016-2.0781-2.9297-4.3438-3.9531-6.7656 0.125 0.3125 0.26562 0.625 0.39062 0.9375-1.0156-2.4414-1.7109-4.9922-2.0703-7.6094 0.046874 0.34375 0.097656 0.69531 0.13672 1.0352-0.35938-2.7031-0.35938-5.4375 0-8.1445-0.046875 0.34375-0.097656 0.69531-0.13672 1.0352 0.35937-2.6172 1.0547-5.1758 2.0703-7.6094-0.125 0.3125-0.26562 0.625-0.39062 0.9375 1.0234-2.4141 2.3516-4.6875 3.9531-6.7656-0.20312 0.26562-0.41016 0.52734-0.61719 0.78906 1.5742-2.0234 3.3906-3.8359 5.4219-5.4219-0.26563 0.20312-0.52734 0.41016-0.78906 0.61719 2.0781-1.6016 4.3438-2.9297 6.7656-3.9531-0.3125 0.125-0.625 0.26562-0.9375 0.39062 2.4414-1.0156 4.9922-1.7109 7.6094-2.0703-0.34375 0.046875-0.69531 0.097656-1.0352 0.13672 2.7031-0.35938 5.4375-0.35938 8.1445 0-0.34375-0.046875-0.69531-0.097657-1.0352-0.13672 2.6172 0.35938 5.1758 1.0547 7.6094 2.0703-0.3125-0.125-0.625-0.26562-0.9375-0.39062 2.4141 1.0234 4.6875 2.3516 6.7656 3.9531-0.26562-0.20312-0.52734-0.41016-0.78906-0.61719 2.0234 1.5742 3.8359 3.3906 5.4219 5.4219-0.20312-0.26562-0.41016-0.52734-0.61719-0.78906 1.6016 2.0781 2.9297 4.3438 3.9531 6.7656-0.125-0.3125-0.26562-0.625-0.39062-0.9375 1.0156 2.4414 1.7109 4.9922 2.0703 7.6094-0.046875-0.34375-0.097656-0.69531-0.13672-1.0352 0.1875 1.3477 0.27344 2.7148 0.27344 4.0742 0 2.0391 1.7969 4.0039 3.9062 3.9062s3.9141-1.7188 3.9062-3.9062c-0.019531-6.8945-2.1172-13.867-6.1406-19.492-1.0625-1.4844-2.207-2.9219-3.4766-4.2266-1.2812-1.3203-2.6758-2.4805-4.1328-3.5938-2.6953-2.0508-5.6953-3.6016-8.8672-4.7656-6.5508-2.4141-14.004-2.6094-20.711-0.70312-6.4844 1.8359-12.508 5.6641-16.797 10.879-1.1641 1.4141-2.2578 2.8906-3.1953 4.4531-0.95703 1.5938-1.7188 3.2617-2.4219 4.9688-1.3203 3.2109-2.0234 6.6328-2.2969 10.086-0.53906 6.9062 1.1914 14.031 4.7734 19.953 3.4766 5.7422 8.7031 10.547 14.836 13.312 1.6992 0.76172 3.4297 1.4453 5.2266 1.9531 1.8359 0.50781 3.7109 0.8125 5.6055 1.0352 3.5352 0.41016 7.1367 0.16406 10.625-0.53906 6.5938-1.3359 12.805-4.8438 17.453-9.6875 4.6953-4.9023 8.0078-11.258 9.043-17.988 0.28125-1.875 0.48828-3.75 0.48828-5.6445 0-2.0391-1.7969-4.0039-3.9062-3.9062-2.1289 0.097656-3.9102 1.7188-3.918 3.9062z" fill="#fff"/>
          <path d="m53.906 19.844v-10.391-1.4844c0-2.0391-1.7969-4.0039-3.9062-3.9062-2.1172 0.097656-3.9062 1.7188-3.9062 3.9062v10.391 1.4844c0 2.0391 1.7969 4.0039 3.9062 3.9062 2.1211-0.097656 3.9062-1.7188 3.9062-3.9062z" fill="#fff"/>
          <path d="m53.906 92.039v-10.391-1.4844c0-2.0391-1.7969-4.0039-3.9062-3.9062-2.1172 0.097657-3.9062 1.7188-3.9062 3.9062v10.391 1.4844c0 2.0391 1.7969 4.0039 3.9062 3.9062 2.1211-0.09375 3.9062-1.7188 3.9062-3.9062z" fill="#fff"/>
          <path d="m19.844 46.094h-10.391-1.4844c-2.0391 0-4.0039 1.7969-3.9062 3.9062 0.097656 2.1172 1.7188 3.9062 3.9062 3.9062h10.391 1.4844c2.0391 0 4.0039-1.7969 3.9062-3.9062-0.097656-2.1172-1.7188-3.9062-3.9062-3.9062z" fill="#fff"/>
          <path d="m92.039 46.094h-10.391-1.4844c-2.0391 0-4.0039 1.7969-3.9062 3.9062 0.097657 2.1172 1.7188 3.9062 3.9062 3.9062h10.391 1.4844c2.0391 0 4.0039-1.7969 3.9062-3.9062-0.09375-2.1172-1.7188-3.9062-3.9062-3.9062z" fill="#fff"/>
          <path d="m55.156 50c0 0.41016-0.03125 0.8125-0.078125 1.2188 0.046875-0.34375 0.097656-0.69531 0.13672-1.0352-0.10938 0.78125-0.3125 1.543-0.61719 2.2734 0.125-0.3125 0.26562-0.625 0.39062-0.9375-0.30469 0.71094-0.69531 1.375-1.1523 2 0.20312-0.26562 0.41016-0.52734 0.61719-0.78906-0.49609 0.64453-1.0625 1.2109-1.7109 1.7109 0.26562-0.20312 0.52734-0.41016 0.78906-0.61719-0.61719 0.46875-1.2891 0.84766-2 1.1523 0.3125-0.125 0.625-0.26562 0.9375-0.39062-0.73438 0.30469-1.4922 0.50781-2.2734 0.61719 0.34375-0.046875 0.69531-0.097656 1.0352-0.13672-0.8125 0.10938-1.6211 0.10938-2.4414 0 0.34375 0.046875 0.69531 0.097656 1.0352 0.13672-0.78125-0.10938-1.543-0.3125-2.2734-0.61719 0.3125 0.125 0.625 0.26562 0.9375 0.39062-0.71094-0.30469-1.375-0.69531-2-1.1523 0.26562 0.20312 0.52734 0.41016 0.78906 0.61719-0.64453-0.49609-1.2109-1.0625-1.7109-1.7109 0.20312 0.26562 0.41016 0.52734 0.61719 0.78906-0.46875-0.61719-0.84766-1.2891-1.1523-2 0.125 0.3125 0.26562 0.625 0.39062 0.9375-0.30469-0.73438-0.50781-1.4922-0.61719-2.2734 0.046874 0.34375 0.097656 0.69531 0.13672 1.0352-0.10938-0.8125-0.10938-1.6211 0-2.4414-0.046875 0.34375-0.097656 0.69531-0.13672 1.0352 0.10937-0.78125 0.3125-1.543 0.61719-2.2734-0.125 0.3125-0.26562 0.625-0.39062 0.9375 0.30469-0.71094 0.69531-1.375 1.1523-2-0.20312 0.26563-0.41016 0.52734-0.61719 0.78906 0.49609-0.64453 1.0625-1.2109 1.7109-1.7109-0.26562 0.20312-0.52734 0.41016-0.78906 0.61719 0.61719-0.46875 1.2891-0.84766 2-1.1523-0.3125 0.125-0.625 0.26562-0.9375 0.39062 0.73438-0.30469 1.4922-0.50781 2.2734-0.61719-0.34375 0.046875-0.69531 0.097656-1.0352 0.13672 0.8125-0.10938 1.6211-0.10938 2.4414 0-0.34375-0.046876-0.69531-0.097657-1.0352-0.13672 0.78125 0.10938 1.543 0.3125 2.2734 0.61719-0.3125-0.125-0.625-0.26562-0.9375-0.39062 0.71094 0.30469 1.375 0.69531 2 1.1523-0.26562-0.20312-0.52734-0.41016-0.78906-0.61719 0.64453 0.49609 1.2109 1.0625 1.7109 1.7109-0.20312-0.26562-0.41016-0.52734-0.61719-0.78906 0.46875 0.61719 0.84766 1.2891 1.1523 2-0.125-0.3125-0.26562-0.625-0.39062-0.9375 0.30469 0.73438 0.50781 1.4922 0.61719 2.2734-0.046875-0.34375-0.097656-0.69531-0.13672-1.0352 0.046875 0.41016 0.078125 0.8125 0.078125 1.2227 0.007812 1.0078 0.42969 2.0508 1.1406 2.7656 0.67188 0.67188 1.7891 1.1914 2.7656 1.1406 2.1016-0.097656 3.9258-1.7188 3.9062-3.9062-0.019531-2.5312-0.74219-5.1953-2.2344-7.2656-0.95703-1.3281-1.9531-2.3438-3.2617-3.3203-0.99609-0.75-2.1289-1.2578-3.293-1.6875-4.7734-1.7578-10.781-0.14844-13.984 3.8203-1.0156 1.25-1.7188 2.4297-2.3125 3.9258-0.49609 1.2305-0.71094 2.5312-0.8125 3.8594-0.1875 2.5 0.50781 5.1562 1.7891 7.3047 1.2578 2.1094 3.2031 3.9922 5.4492 5.0078 1.5547 0.70312 2.9297 1.0859 4.6172 1.2695 1.2891 0.14844 2.5977 0.007813 3.8672-0.24219 2.6172-0.50781 5.2422-2.0625 6.9414-4.1016 1.1133-1.3359 1.875-2.6367 2.5-4.2656 0.51562-1.3477 0.73438-2.8594 0.74219-4.2969 0.019532-2.0391-1.8047-4.0039-3.9062-3.9062-2.1367 0.089844-3.8945 1.7109-3.9141 3.8984z" fill="#fff"/>
        </g>
        </svg>';
      break;
    case 'search':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>';
      break;
    case 'map-pin':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>';
      break;
    case 'phone':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-phone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" /></svg>';
      break;
    case 'clock':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>';
      break;
		case 'document':
			$value = '<svg id="List-File--Streamline-Atlas" xmlns="http://www.w3.org/2000/svg" viewBox="-0.5 -0.5 16 16" height="16" width="16"><desc>List File Streamline Icon: https://streamlinehq.com</desc><defs></defs><path d="m11.08125 6.90625 -4.7749999999999995 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m11.08125 9.2875 -4.7749999999999995 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m11.08125 11.675 -4.7749999999999995 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m12.86875 3.9187499999999997 0 10.14375 -10.7375 0 0 -13.125 7.75625 0 2.9812499999999997 2.9812499999999997z" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m12.86875 3.9187499999999997 0 0.6 -3.5812500000000003 0 0 -3.5812500000000003 0.6 0 2.9812499999999997 2.9812499999999997z" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m3.9187499999999997 6.90625 1.1937499999999999 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m3.9187499999999997 9.2875 1.1937499999999999 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path><path d="m3.9187499999999997 11.675 1.1937499999999999 0" fill="none" stroke="#bd0505ff" stroke-miterlimit="10" stroke-width="1"></path></svg>';
			break;
		case 'download':
			$value = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" id="Download--Streamline-Block-Free" height="16" width="16"><desc>Download Streamline Icon: https://streamlinehq.com</desc><path fill="#000000" d="M11 0H5v4H1l7 7 7 -7h-4V0Z" stroke-width="1"></path><path fill="#000000" d="M16 13v3H0v-3h16Z" stroke-width="1"></path></svg>';
			break;
    case 'chevrons-down':
      $value = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevrons-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7l5 5l5 -5" /><path d="M7 13l5 5l5 -5" /></svg>';
			break;
  endswitch;

  return $value;
}

function meatdeli_get_socials($args = [])
{
  if (empty($args) || !is_array($args)) {
    $args = ['facebook', 'instagram', 'youtube'];
  }

  $output = [];

  foreach ($args as $key) {
    $value = get_field($key . '_url', 'option');
    if (!empty($value)) {
      $output[$key] = $value;
    }
  }

  return $output;
}
