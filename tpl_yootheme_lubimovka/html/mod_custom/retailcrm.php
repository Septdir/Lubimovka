<?php
/*
 * @package     Lubimovka Site Package
 * @subpackage  tpl_yootheme_lubimovka
 * @version     __DEPLOY_VERSION__
 * @author      RadicalMart Team - radicalmart.ru
 * @copyright   Copyright (c) 2026 RadicalMart. All rights reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 * @link        https://radicalmart.ru/
 */

defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\Component\RadicalMart\Administrator\Helper\ParamsHelper;
use Joomla\Plugin\RadicalMart\RetailCRM\Helper\RetailCRMHelper;

/** @var SiteApplication $app */
$user    = $app->getIdentity();
$options = [];

if ($user && !$user->guest)
{
	$prefix = ParamsHelper::getComponentParams()->get('retailcrm_id_prefix', 'rm');

	$options['customer'] = [
			'customer_id' => RetailCRMHelper::getExternalId($prefix, 'customer', $user->id),
			'name'        => $user->name,
	];
}

?>
<script>
	<?php if ($options) : ?>
	window._rcco = <?php echo json_encode($options, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
	<?php endif; ?>
	window._rcct = 'bdf9b2324e9151fc801cde684422f2071d507df1e4944b6a17757f8ca06a10c6';

	(function () {
		var delay = 3000;

		function loadRetailCrmWidget() {
			if (document.querySelector('script[data-retailcrm-widget]')) {
				return;
			}

			var script = document.createElement('script');
			script.type = 'text/javascript';
			script.src = 'https://c.retailcrm.tech/widget/loader.js';
			script.async = true;
			script.dataset.retailcrmWidget = '1';

			document.head.appendChild(script);
		}

		function scheduleIdleLoad() {
			window.setTimeout(function () {
				if ('requestIdleCallback' in window) {
					window.requestIdleCallback(loadRetailCrmWidget, {
						timeout: 5000
					});
				} else {
					loadRetailCrmWidget();
				}
			}, delay);
		}

		if (document.readyState === 'complete') {
			scheduleIdleLoad();
		} else {
			window.addEventListener('load', scheduleIdleLoad, {once: true});
		}
	})();
</script>
