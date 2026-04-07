(function () {
	'use strict';

	var ICON_URI = 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiIHN0YW5kYWxvbmU9Im5vIj8+PCFET0NUWVBFIHN2ZyBQVUJMSUMgIi0vL1czQy8vRFREIFNWRyAxLjEvL0VOIiAiaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkIj48c3ZnIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHZpZXdCb3g9IjAgMCA3MTEgNzExIiB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHhtbDpzcGFjZT0icHJlc2VydmUiIHhtbG5zOnNlcmlmPSJodHRwOi8vd3d3LnNlcmlmLmNvbS8iIHN0eWxlPSJmaWxsLXJ1bGU6ZXZlbm9kZDtjbGlwLXJ1bGU6ZXZlbm9kZDtzdHJva2UtbGluZWpvaW46cm91bmQ7c3Ryb2tlLW1pdGVybGltaXQ6MjsiPjxyZWN0IGlkPSJpY29uIiB4PSIwIiB5PSIwIiB3aWR0aD0iNzEwLjc5MiIgaGVpZ2h0PSI3MTAuNzkyIiBzdHlsZT0iZmlsbDpub25lOyIvPjxnPjxwYXRoIGQ9Ik0zNTUuMzk2LDU0Ljg4NWMxNjUuODU3LDAgMzAwLjUxMSwxMzQuNjU0IDMwMC41MTEsMzAwLjUxMWMtMCwxNjUuODU3IC0xMzQuNjU0LDMwMC41MTEgLTMwMC41MTEsMzAwLjUxMWMtMTY1Ljg1NywtMCAtMzAwLjUxMSwtMTM0LjY1NCAtMzAwLjUxMSwtMzAwLjUxMWMwLC0xNjUuODU3IDEzNC42NTQsLTMwMC41MTEgMzAwLjUxMSwtMzAwLjUxMVptLTAsNDYuMjMyYy0xNDAuMzQsMCAtMjU0LjI3OSwxMTMuOTM5IC0yNTQuMjc5LDI1NC4yNzljMCwxNDAuMzQgMTEzLjkzOSwyNTQuMjc5IDI1NC4yNzksMjU0LjI3OWMxNDAuMzQsLTAgMjU0LjI3OSwtMTEzLjkzOSAyNTQuMjc5LC0yNTQuMjc5Yy0wLC0xNDAuMzQgLTExMy45MzksLTI1NC4yNzkgLTI1NC4yNzksLTI1NC4yNzlaIiBzdHlsZT0iZmlsbDojMjk3MGZmOyIvPjxjaXJjbGUgY3g9IjM1NS4zOTYiIGN5PSIzNTUuMzk2IiByPSIyMDguMDQ2IiBzdHlsZT0iZmlsbDojODRhZGZmOyIvPjwvZz48L3N2Zz4=';

	tinymce.PluginManager.add('howdygo_demo', function (editor) {
		editor.addButton('howdygo_demo', {
			title: 'Add HowdyGo Demo',
			image: ICON_URI,
			onclick: function () {
				openDialog(editor);
			},
		});
	});

	function openDialog(editor) {
		editor.windowManager.open({
			title: 'Insert HowdyGo Demo',
			width: 480,
			height: 260,
			body: [
				{
					type: 'textbox',
					name: 'shareUrl',
					label: 'Share URL',
					placeholder: 'https://app.howdygo.com/share/...',
					tooltip: 'Paste your HowdyGo demo share URL',
				},
				{
					type: 'checkbox',
					name: 'launchScreen',
					label: 'Show launch screen',
					checked: false,
				},
				{
					type: 'textbox',
					name: 'launchButtonText',
					label: 'Launch button text',
					value: 'Take a tour',
				},
				{
					type: 'listbox',
					name: 'mobileStrategy',
					label: 'Mobile strategy',
					values: [
						{ text: 'Open in new tab', value: 'newTab' },
						{ text: 'Embed inline', value: 'inline' },
					],
				},
			],
			onsubmit: function (e) {
				var data = e.data;
				var url = data.shareUrl.trim();

				if (!url) {
					editor.windowManager.alert('Please enter a HowdyGo share URL.');
					return;
				}

				if (!/^https:\/\/app\.howdygo\.com\/share\/[a-zA-Z0-9_-]+$/.test(url)) {
					editor.windowManager.alert(
						'Please enter a valid HowdyGo share URL (e.g. https://app.howdygo.com/share/abc123)'
					);
					return;
				}

				var shortcode = '[howdygo url="' + url + '"';

				if (data.launchScreen) {
					shortcode += ' launch_screen="true"';
					if (data.launchButtonText && data.launchButtonText !== 'Take a tour') {
						shortcode += ' launch_button_text="' + data.launchButtonText.replace(/"/g, '&quot;') + '"';
					}
					if (data.mobileStrategy && data.mobileStrategy !== 'newTab') {
						shortcode += ' mobile_strategy="' + data.mobileStrategy + '"';
					}
				}

				shortcode += ']';

				editor.insertContent(shortcode);
			},
		});
	}
})();
