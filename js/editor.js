/* Leave out the kinds of group that the site doesn't use. */
wp.domReady(() => {
	['group-row', 'group-stack', 'group-grid'].forEach((name) => wp.blocks.unregisterBlockVariation('core/group', name));
});
