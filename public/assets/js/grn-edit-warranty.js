var grnBatchSequence = 0;
window.grnEditBatchKey = function (row) {
    var id = row.find('.id').val();
    if (id) return 'line_' + id;
    var key = row.attr('data-batch-key');
    if (!key) {
        key = 'new_' + (++grnBatchSequence);
        row.attr('data-batch-key', key);
    }
    return key;
};
window.initGrnEditWarranty = function (data, productTypes) {
    'use strict';
    var modal = $('#serialWarrantyModal');
    var container = $('#serialWarrantyFields');
    var activeRow;
    function field(block, label, className, value, type) {
        var group = $('<div class="form-group">').appendTo(block);
        var required = /\s\*$/.test(label);
        var caption = $('<label class="font-weight-bold text-dark mb-1 d-block">')
            .text(required ? label.replace(/\s\*$/, '') : label).appendTo(group);
        if (required) $('<span class="text-danger">').text(' *').appendTo(caption);
        return $('<input>').attr('type', type || 'text').addClass('form-control ' + className).val(value == null ? '' : value).appendTo(group);
    }
    function unitBlock(productId, index, unit, batchKey) {
        var block = $('<div class="unit-serial-block border rounded p-3 mb-3 bg-white shadow-sm">').data('unit', unit);
        var header = $('<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">').appendTo(block);
        $('<span class="badge badge-primary px-3 py-1 font-weight-bold">').text('Unit #' + (index + 1)).appendTo(header);
        var sold = unit.status != null && Number(unit.status) !== 0;
        var serialRow = $('<div class="row">').appendTo(block);
        field($('<div class="col-12">').appendTo(serialRow), 'Serial Number / Color *', 'serial-number-input', unit.serial)
            .attr('placeholder', 'Enter Serial Number / Color').prop('readonly', sold);
        if (sold) {
            $('<small class="d-block text-muted">').text('Invoiced unit: serial is preserved.').appendTo(block);
        }
        return block;
    }
    $(document).on('click', '.add-serial-warranty-btn', function () {
        activeRow = $(this).closest('tr');
        var productId = activeRow.find('.item').val();
        var quantity = parseInt(activeRow.find('.receive_quantity').val(), 10) || 0;
        if (!productId || quantity < 1) { AppMessages.warning('Select a product and enter Received Quantity first.'); return; }
        modal.data('product-id', productId);
        var batchKey = window.grnEditBatchKey(activeRow);
        modal.data('batch-key', batchKey);
        container.empty();
        var storage = activeRow.find('.row-serial-storage');
        var blocks = storage.children('.unit-serial-block').detach();
        for (var i = 0; i < quantity; i++) {
            container.append(blocks[i] || unitBlock(productId, i, (data[batchKey] || [])[i] || {}, batchKey));
        }
        modal.find('.modal-title').text('Serial Number / Color - ' + activeRow.find('.item option:selected').text());
        modal.modal('show');
    });
    $('#saveSerialWarranty').on('click', function () {
        var blocks = container.children('.unit-serial-block');
        var units = [];
        var valid = true;
        blocks.each(function () {
            var block = $(this);
            var unit = Object.assign({}, block.data('unit') || {});
            unit.serial = block.find('.serial-number-input').val().trim();
            var sold = unit.status != null && Number(unit.status) !== 0;
            if (!sold && !unit.serial) valid = false;
            units.push(unit);
        });
        if (!valid) { AppMessages.warning('Serial Number / Color is required for every unit.'); return; }
        data[modal.data('batch-key')] = units;
        modal.modal('hide');
    });
    modal.on('hidden.bs.modal', function () {
        if (!activeRow) return;
        var storage = activeRow.find('.row-serial-storage');
        if (!storage.length) storage = $('<div class="row-serial-storage d-none">').appendTo(activeRow.find('td:first'));
        storage.empty().append(container.children().detach());
    });
    return function () {
        var missing = null;
        $('#grn-edit-form select.item').each(function () {
            var count = Number($(this).closest('tr').find('.receive_quantity').val());
            var units = data[window.grnEditBatchKey($(this).closest('tr'))] || [];
            var valid = count > 0 && Number.isInteger(count) && units.length === count && units.every(function (unit) {
                if (unit.id && unit.status != null && Number(unit.status) !== 0) return true;
                return Boolean(String(unit.serial || '').trim());
            });
            if (!valid && !missing) missing = $(this).find('option:selected').text() || 'Product';
        });
        if (missing) {
            var message = missing + ': Add or update Serial Number / Color for every received unit before updating the GRN.';
            if (typeof Swal !== 'undefined') Swal.fire({type: 'warning', title: 'Serial Number / Color required', text: message});
            else alert(message);
            return false;
        }
        return true;
    };
};
