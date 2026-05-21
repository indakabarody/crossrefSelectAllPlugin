<?php
/**
 * @file CrossrefSelectAllPlugin.inc.php
 *
 * Copyright (c) 2026 Indaka Barody
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class CrossrefSelectAllPlugin
 * @brief Plugin class to add "Select All" button to CrossRef export plugin.
 */

import('lib.pkp.classes.plugins.GenericPlugin');

class CrossrefSelectAllPlugin extends GenericPlugin {

	/**
	 * @copydoc Plugin::register()
	 */
	public function register($category, $path, $mainContextId = NULL) {
		$success = parent::register($category, $path, $mainContextId);
		if ($success && $this->getEnabled()) {
			HookRegistry::register('TemplateManager::display', [$this, 'addSelectAllJs']);
		}
		return $success;
	}

	/**
	 * Provide a name for this plugin
	 *
	 * @return string
	 */
	public function getDisplayName() {
		return __('plugins.generic.crossrefSelectAll.displayName');
	}

	/**
	 * Provide a description for this plugin
	 *
	 * @return string
	 */
	public function getDescription() {
		return __('plugins.generic.crossrefSelectAll.description');
	}

	/**
	 * Add the JS script to the crossref export template
	 *
	 * @param string $hookName
	 * @param array $args
	 * @return boolean
	 */
	public function addSelectAllJs($hookName, $args) {
		static $selectAllJsAdded = false;
		if ($selectAllJsAdded) return false;

		$templateMgr = $args[0];
		$template = $args[1];

		$request = Application::get()->getRequest();
		$router = $request->getRouter();
		
		if (is_a($router, 'PKPPageRouter')) {
			$page = $router->getRequestedPage($request);
			$op = $router->getRequestedOp($request);
			$routerArgs = $router->getRequestedArgs($request);

			// Check if we are on the CrossRef export plugin page
			if ($page === 'management' && $op === 'importexport' && in_array('CrossRefExportPlugin', $routerArgs)) {
				$selectAllJsAdded = true;
				
				$selectAllText = __('plugins.generic.crossrefSelectAll.selectAll');
				$deselectAllText = __('plugins.generic.crossrefSelectAll.deselectAll');
				
				$inlineScript = "
					<script type=\"text/javascript\">
						var crossrefSelectAllStrings = {
							selectAll: " . json_encode($selectAllText) . ",
							deselectAll: " . json_encode($deselectAllText) . "
						};
					</script>
				";
				
				$templateMgr->addHeader('crossrefSelectAllStrings', $inlineScript);
				$templateMgr->addJavaScript(
					'crossrefSelectAllJs',
					$request->getBaseUrl() . '/' . $this->getPluginPath() . '/js/selectAll.js',
					['contexts' => 'backend']
				);
			}
		}
		return false;
	}
}
