<!-- Modal -->
<div class="modal fade " id="modalSample" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="supportModalLabel">Support Enquiry</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group mb-2">
                        <label><?=lang('Category ')?></label>
                        <?=form_dropdown('SupportCategory', SUPPORT_COMPANY_CATEGORIES, 'company', ['class'=>'form-control form-control-solid form-control-lg selectpicker clsSupportCategory']) ?>
                    </div>
                    <div class="form-group mb-2">
                        <label class="col-4">Subject </label>
                        <input type="text" class="form-control form-control-solid form-control-lg bg-white border border-secondary" placeholder="Subject">
                    </div>
                    <div class="form-group mb-2">
                        <label>Content</label>
                        <textarea class="form-control form-control-solid form-control-lg bg-white border border-secondary" rows="4"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary clsBtnSave">Submit</button>
            </div>
        </div>
    </div>
</div>