/*
 * WebMCP: exposes KB Motion tools to AI agents running in the browser
 * (https://webmachinelearning.github.io/webmcp/). Read-only tools call the site's public MCP endpoint;
 * browser tools only navigate or open the chat, so the visitor always stays in control of purchases and forms.
 */
(function () {
	'use strict';
	var A = window.KBM_AGENT;
	if (!A) return;
	var mc = (document && document.modelContext) || (navigator && navigator.modelContext);
	if (!mc || typeof mc.registerTool !== 'function') return;

	var ctrl = typeof AbortController === 'function' ? new AbortController() : null;
	var seq = 0;

	function text(t, data) {
		var r = { content: [{ type: 'text', text: String(t) }] };
		if (data) r.structuredContent = data;
		return r;
	}

	function callServer(name, args) {
		return fetch(A.mcp, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'Accept': 'application/json, text/event-stream' },
			body: JSON.stringify({ jsonrpc: '2.0', id: ++seq, method: 'tools/call', params: { name: name, arguments: args || {} } })
		})
			.then(function (r) { return r.json(); })
			.then(function (j) {
				if (j.error) throw new Error(j.error.message || 'MCP error');
				return j.result;
			});
	}

	function register(def) {
		try {
			var p = mc.registerTool(def, ctrl ? { signal: ctrl.signal } : undefined);
			if (p && typeof p.catch === 'function') p.catch(function () {});
		} catch (e) { /* tool already registered or API mismatch: ignore */ }
	}

	// Read-only tools, same definitions as the MCP server at /mcp.
	(A.tools || []).forEach(function (t) {
		register({
			name: t.name,
			title: t.title,
			description: t.description,
			inputSchema: t.inputSchema,
			annotations: t.annotations,
			execute: function (args) { return callServer(t.name, args); }
		});
	});

	var pages = A.pages || {};
	register({
		name: 'open_page',
		title: 'KB Motion: otwórz stronę',
		description: 'Navigate this tab to a KB Motion page: home, karnety (memberships and prices), treningi-personalne (personal training and trainer booking form), trening-probny (free consultation form), trenerzy (trainers), grafik-zajec (class schedule), bufet, kontakt (contact form, map), instrukcja (how to enter the studio), koszyk (cart).',
		inputSchema: {
			type: 'object',
			properties: { page: { type: 'string', enum: Object.keys(pages), description: 'Page to open.' } },
			required: ['page'],
			additionalProperties: false
		},
		annotations: { readOnlyHint: true },
		execute: function (args) {
			var url = pages[args && args.page];
			if (!url) return text('Unknown page. Use one of: ' + Object.keys(pages).join(', '));
			setTimeout(function () { location.href = url; }, 50);
			return text('Opening ' + url);
		}
	});

	register({
		name: 'add_to_cart',
		title: 'KB Motion: dodaj do koszyka',
		description: 'Add a simple product (e.g. a membership or a personal training package) to the visitor\'s cart and open the cart. Get product ids from list_offers (items that have add_to_cart_url). Products with variants (e.g. personal training with a chosen trainer) must be chosen on their product page instead. Payment is always completed by the visitor.',
		inputSchema: {
			type: 'object',
			properties: { product_id: { type: 'integer', minimum: 1, description: 'Product id from list_offers.' } },
			required: ['product_id'],
			additionalProperties: false
		},
		annotations: { readOnlyHint: false, destructiveHint: false },
		execute: function (args) {
			var id = parseInt(args && args.product_id, 10);
			if (!id || !pages.koszyk) return text('Invalid product_id.');
			var url = pages.koszyk + (pages.koszyk.indexOf('?') < 0 ? '?' : '&') + 'add-to-cart=' + id;
			setTimeout(function () { location.href = url; }, 50);
			return text('Adding product ' + id + ' to the cart: ' + url);
		}
	});

	if (A.chat) {
		register({
			name: 'ask_assistant',
			title: 'KB Motion: zapytaj asystenta',
			description: 'Ask the KB Motion on-site assistant a question in natural language (Polish preferred). The question and answer also appear in the chat window on the page.',
			inputSchema: {
				type: 'object',
				properties: { question: { type: 'string', minLength: 2, maxLength: 1000, description: 'The question.' } },
				required: ['question'],
				additionalProperties: false
			},
			annotations: { readOnlyHint: true, openWorldHint: false },
			execute: function (args) {
				var q = String((args && args.question) || '').trim();
				if (!q) return text('Empty question.');
				if (!window.kbmChat || typeof window.kbmChat.ask !== 'function') return text('Chat is not available on this page.');
				return Promise.resolve(window.kbmChat.ask(q)).then(function (reply) {
					return text(reply || 'No answer right now. Contact: ' + (pages.kontakt || ''));
				});
			}
		});
	}

	window.addEventListener('pagehide', function () { if (ctrl) ctrl.abort(); });
})();
