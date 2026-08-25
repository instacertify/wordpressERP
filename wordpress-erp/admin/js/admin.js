(function ($) {
	'use strict';

	function money(n) {
		return '$' + (Math.round(n * 100) / 100).toFixed(2);
	}

	function recalc() {
		var subtotal = 0;
		$('#werp-lines tbody tr').each(function () {
			var $row = $(this);
			var qty = parseFloat($row.find('.werp-qty').val()) || 0;
			var price = parseFloat($row.find('.werp-price').val()) || 0;
			var line = qty * price;
			subtotal += line;
			$row.find('.werp-line-total').text(money(line));
		});
		var taxRate = parseFloat($('.werp-tax-rate').val()) || 0;
		var tax = subtotal * (taxRate / 100);
		$('#werp-subtotal').text(money(subtotal));
		$('#werp-tax-amount').text(money(tax));
		$('#werp-grand-total').text(money(subtotal + tax));
	}

	function nextIndex() {
		var max = -1;
		$('#werp-lines tbody tr').each(function () {
			var name = $(this).find('select, input').first().attr('name') || '';
			var m = name.match(/items\[(\d+)\]/);
			if (m) {
				max = Math.max(max, parseInt(m[1], 10));
			}
		});
		return max + 1;
	}

	function productOptionsHtml() {
		var html = '<option value="">Custom / none</option>';
		var products = (window.werpAdmin && werpAdmin.products) || {};
		Object.keys(products).forEach(function (id) {
			var p = products[id];
			html +=
				'<option value="' +
				id +
				'" data-price="' +
				p.price +
				'">' +
				$('<div>').text(p.label).html() +
				'</option>';
		});
		return html;
	}

	function bindRow($row) {
		$row.on('input change', '.werp-qty, .werp-price, .werp-tax-rate', recalc);
		$row.on('change', '.werp-product-select', function () {
			var $opt = $(this).find('option:selected');
			var price = $opt.data('price');
			var label = $opt.text();
			if (price !== undefined && $opt.val()) {
				$row.find('.werp-price').val(price);
				if (!$row.find('.werp-desc').val()) {
					$row.find('.werp-desc').val(label.replace(/\s*\(.*\)$/, ''));
				}
			}
			recalc();
		});
		$row.on('click', '.werp-remove-line', function (e) {
			e.preventDefault();
			if ($('#werp-lines tbody tr').length > 1) {
				$row.remove();
				recalc();
			}
		});
	}

	$(function () {
		if (!$('#werp-invoice-form').length) {
			return;
		}

		$('#werp-lines tbody tr').each(function () {
			bindRow($(this));
		});

		$(document).on('input change', '.werp-tax-rate', recalc);

		$('#werp-add-line').on('click', function (e) {
			e.preventDefault();
			var i = nextIndex();
			var removeLabel = (werpAdmin.i18n && werpAdmin.i18n.remove) || 'Remove';
			var $row = $(
				'<tr class="werp-line">' +
					'<td><select name="items[' +
					i +
					'][product_id]" class="werp-product-select">' +
					productOptionsHtml() +
					'</select></td>' +
					'<td><input type="text" name="items[' +
					i +
					'][description]" class="widefat werp-desc"></td>' +
					'<td><input type="number" step="0.01" min="0" name="items[' +
					i +
					'][quantity]" value="1" class="small-text werp-qty"></td>' +
					'<td><input type="number" step="0.01" min="0" name="items[' +
					i +
					'][unit_price]" value="0" class="small-text werp-price"></td>' +
					'<td class="werp-line-total">$0.00</td>' +
					'<td><button type="button" class="button-link-delete werp-remove-line">' +
					removeLabel +
					'</button></td>' +
					'</tr>'
			);
			$('#werp-lines tbody').append($row);
			bindRow($row);
			recalc();
		});

		recalc();
	});
})(jQuery);
