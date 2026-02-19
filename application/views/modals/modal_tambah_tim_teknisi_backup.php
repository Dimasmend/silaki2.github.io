<div class="container-fluid">
  <div class="well">
    <div class="form-msg"></div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h3 class="text-center mb-4">Tambah Data Tim Teknisi</h3>

    <form id="form-tambah-tim_teknisi" method="POST" class="px-3">
      <!-- Nama Tim -->
      <div class="form-group">
        <label for="namaTim">Nama Tim</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
          <input type="text" class="form-control" placeholder="Nama Tim" name="nama" id="namaTim" required>
        </div>
      </div>

      <!-- Pilih Anggota Tim dengan Checklist -->
      <div class="form-group">
        <label>Pilih Anggota Tim <span class="text-danger">*</span></label>
        <div class="well" style="max-height: 300px; overflow-y: auto; padding: 10px;">
          <!-- Check All / Uncheck All -->
          <div class="row" style="margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
            <div class="col-xs-12">
              <button type="button" id="checkAll" class="btn btn-sm btn-success" style="margin-right: 5px;">
                <i class="glyphicon glyphicon-check"></i> Pilih Semua
              </button>
              <button type="button" id="uncheckAll" class="btn btn-sm btn-warning">
                <i class="glyphicon glyphicon-unchecked"></i> Batal Pilih Semua
              </button>
              <span class="text-info pull-right" id="selectedCount">Terpilih: 0</span>
            </div>
          </div>
          
          <!-- Checklist Anggota -->
          <div class="row" id="anggotaChecklistContainer">
            <?php foreach($dataTeknisi as $index => $teknisi): ?>
              <div class="col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 8px;">
                <div class="checkbox">
                  <label style="font-weight: normal; cursor: pointer; padding: 5px; border-radius: 3px; transition: background-color 0.2s;" 
                         onmouseover="this.style.backgroundColor='#f5f5f5'" 
                         onmouseout="this.style.backgroundColor='transparent'">
                    <input type="checkbox" 
                           name="anggota[]" 
                           value="<?= $teknisi->id ?>" 
                           class="anggota-checkbox"
                           data-nama="<?= htmlspecialchars($teknisi->nama) ?>">
                    <span style="margin-left: 5px;"><?= htmlspecialchars($teknisi->nama) ?></span>
                  </label>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        
        <!-- Pesan validasi -->
        <div id="anggota-validation" class="text-danger" style="display: none; margin-top: 5px;">
          <i class="glyphicon glyphicon-exclamation-sign"></i> 
          Minimal harus memilih 1 anggota tim!
        </div>
      </div>

      <!-- Tombol -->
      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
          <i class="glyphicon glyphicon-ok"></i> Tambah Data
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Javascript Checklist Manager -->
<script type="text/javascript">
$(document).ready(function() {
    'use strict';
    
    // Configuration
    const CONFIG = {
        modalId: '#tambah-tim_teknisi',
        formId: '#form-tambah-tim_teknisi',
        checkboxClass: '.anggota-checkbox',
        checkAllBtn: '#checkAll',
        uncheckAllBtn: '#uncheckAll',
        selectedCountDisplay: '#selectedCount',
        validationMsg: '#anggota-validation',
        submitBtn: '#submitBtn'
    };
    
    /**
     * Tim Teknisi Checklist Manager
     * Professional class for managing team member selection with checklist
     */
    class TimTeknisiChecklistManager {
        constructor() {
            this.selectedMembers = new Set(); // Track selected member IDs
            this.memberNames = new Map(); // Map ID to name for display
            this.isInitialized = false;
            this.init();
        }
        
        /**
         * Initialize the manager
         */
        init() {
            this.bindEvents();
            this.updateDisplay();
            this.isInitialized = true;
            console.log('TimTeknisiChecklistManager initialized successfully');
        }
        
        /**
         * Bind all necessary events
         */
        bindEvents() {
            // Checkbox change events
            $(document).on('change', CONFIG.checkboxClass, (e) => {
                this.handleCheckboxChange(e);
            });
            
            // Check All button
            $(CONFIG.checkAllBtn).on('click', () => {
                this.checkAll();
            });
            
            // Uncheck All button  
            $(CONFIG.uncheckAllBtn).on('click', () => {
                this.uncheckAll();
            });
            
            // Modal events
            $(CONFIG.modalId).on('show.bs.modal', () => {
                this.resetForm();
            });
            
            $(CONFIG.modalId).on('hidden.bs.modal', () => {
                this.resetForm();
            });
            
            // Form submission
            $(CONFIG.formId).on('submit', (e) => {
                return this.handleFormSubmit(e);
            });
        }
        
        /**
         * Handle checkbox change
         * @param {Event} e - Change event
         */
        handleCheckboxChange(e) {
            const $checkbox = $(e.target);
            const memberId = $checkbox.val();
            const memberName = $checkbox.data('nama');
            const isChecked = $checkbox.is(':checked');
            
            if (isChecked) {
                this.selectedMembers.add(memberId);
                this.memberNames.set(memberId, memberName);
                console.log(`Added member: ${memberName} (ID: ${memberId})`);
            } else {
                this.selectedMembers.delete(memberId);
                this.memberNames.delete(memberId);
                console.log(`Removed member: ${memberName} (ID: ${memberId})`);
            }
            
            this.updateDisplay();
            this.validateSelection();
        }
        
        /**
         * Check all checkboxes
         */
        checkAll() {
            $(CONFIG.checkboxClass).each((index, checkbox) => {
                const $checkbox = $(checkbox);
                if (!$checkbox.is(':checked')) {
                    $checkbox.prop('checked', true);
                    const memberId = $checkbox.val();
                    const memberName = $checkbox.data('nama');
                    this.selectedMembers.add(memberId);
                    this.memberNames.set(memberId, memberName);
                }
            });
            
            this.updateDisplay();
            this.validateSelection();
            console.log('All members selected');
        }
        
        /**
         * Uncheck all checkboxes
         */
        uncheckAll() {
            $(CONFIG.checkboxClass).prop('checked', false);
            this.selectedMembers.clear();
            this.memberNames.clear();
            
            this.updateDisplay();
            this.validateSelection();
            console.log('All members unselected');
        }
        
        /**
         * Update selected count display
         */
        updateDisplay() {
            const count = this.selectedMembers.size;
            $(CONFIG.selectedCountDisplay).text(`Terpilih: ${count}`);
            
            // Update button states
            const totalCheckboxes = $(CONFIG.checkboxClass).length;
            const allChecked = count === totalCheckboxes;
            const noneChecked = count === 0;
            
            $(CONFIG.checkAllBtn).prop('disabled', allChecked);
            $(CONFIG.uncheckAllBtn).prop('disabled', noneChecked);
        }
        
        /**
         * Validate selection (minimum 1 member)
         */
        validateSelection() {
            const isValid = this.selectedMembers.size > 0;
            
            if (isValid) {
                $(CONFIG.validationMsg).hide();
                $(CONFIG.submitBtn).removeClass('disabled').prop('disabled', false);
            } else {
                $(CONFIG.validationMsg).show();
                $(CONFIG.submitBtn).addClass('disabled').prop('disabled', true);
            }
            
            return isValid;
        }
        
        /**
         * Handle form submission with validation
         * @param {Event} e - Submit event
         */
        handleFormSubmit(e) {
            console.log('Form submission started...');
            
            // Validate selection
            if (!this.validateSelection()) {
                e.preventDefault();
                
                // Show error message
                $(CONFIG.validationMsg).show().effect('shake', {times: 2}, 300);
                
                // Scroll to validation message
                $('html, body').animate({
                    scrollTop: $(CONFIG.validationMsg).offset().top - 100
                }, 500);
                
                console.error('Form submission blocked: No members selected');
                return false;
            }
            
            // Log selected members for debugging
            console.log('Selected members:', {
                ids: Array.from(this.selectedMembers),
                names: Array.from(this.memberNames.values()),
                count: this.selectedMembers.size
            });
            
            console.log('Form validation passed, submitting...');
            return true;
        }
        
        /**
         * Reset form and clear all selections
         */
        resetForm() {
            console.log('Resetting form...');
            
            // Clear internal state
            this.selectedMembers.clear();
            this.memberNames.clear();
            
            // Reset HTML form
            $(CONFIG.formId)[0].reset();
            
            // Uncheck all checkboxes
            $(CONFIG.checkboxClass).prop('checked', false);
            
            // Hide validation message
            $(CONFIG.validationMsg).hide();
            
            // Update display
            this.updateDisplay();
            this.validateSelection();
            
            console.log('Form reset completed');
        }
        
        /**
         * Get current selections
         * @returns {Object} Object with selected IDs and names
         */
        getCurrentSelections() {
            return {
                ids: Array.from(this.selectedMembers),
                names: Array.from(this.memberNames.values()),
                count: this.selectedMembers.size,
                map: Object.fromEntries(this.memberNames)
            };
        }
        
        /**
         * Check if member is selected
         * @param {string} memberId - Member ID to check
         * @returns {boolean} True if selected
         */
        isMemberSelected(memberId) {
            return this.selectedMembers.has(memberId);
        }
        
        /**
         * Log current state for debugging
         */
        logCurrentState() {
            console.log('=== Checklist State ===');
            console.log('Selected members:', this.getCurrentSelections());
            console.log('Is valid:', this.validateSelection());
            console.log('====================');
        }
    }
    
    // Initialize the manager
    window.timTeknisiChecklistManager = new TimTeknisiChecklistManager();
    
    // Export for debugging purposes
    window.debugTimTeknisiChecklist = () => {
        console.log('=== Debug Info ===');
        window.timTeknisiChecklistManager.logCurrentState();
        console.log('Configuration:', CONFIG);
    };
    
    console.log('Tim Teknisi Checklist system loaded successfully. Use debugTimTeknisiChecklist() for debugging.');
});
</script>

<!-- Additional CSS for enhanced UI -->
<style>
.checkbox {
    margin-top: 0;
    margin-bottom: 0;
}

.checkbox label {
    margin-bottom: 0;
    font-weight: normal;
}

.checkbox input[type="checkbox"] {
    margin-top: 2px;
}

#anggotaChecklistContainer .checkbox label:hover {
    background-color: #f5f5f5;
}

#submitBtn.disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#selectedCount {
    font-weight: bold;
    color: #337ab7;
}

.form-group .well {
    background-color: #fafafa;
    border: 1px solid #e3e3e3;
}

/* Animation for validation message */
@keyframes shake {
    0%, 20%, 40%, 60%, 80% {
        transform: translateX(-10px);
    }
    10%, 30%, 50%, 70%, 90% {
        transform: translateX(10px);
    }
}
</style>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="anggota6">Anggota 6</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
              <select name="anggota6" id="anggota6" class="form-control select2">
                <option value="">-- Pilih Anggota 6 --</option>
                <?php foreach($dataTeknisi as $teknisi): ?>
                  <option value="<?= $teknisi->id ?>"><?= $teknisi->nama ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Anggota 7 & 8 dalam satu baris -->
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="anggota7">Anggota 7</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
              <select name="anggota7" id="anggota7" class="form-control select2">
                <option value="">-- Pilih Anggota 7 --</option>
                <?php foreach($dataTeknisi as $teknisi): ?>
                  <option value="<?= $teknisi->id ?>"><?= $teknisi->nama ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="anggota8">Anggota 8</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
              <select name="anggota8" id="anggota8" class="form-control select2">
                <option value="">-- Pilih Anggota 8 --</option>
                <?php foreach($dataTeknisi as $teknisi): ?>
                  <option value="<?= $teknisi->id ?>"><?= $teknisi->nama ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Tombol -->
      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-primary btn-block">
          <i class="glyphicon glyphicon-ok"></i> Tambah Data
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Javascript Select2 -->
<script type="text/javascript">
$(document).ready(function() {
    'use strict';
    
    // Configuration
    const CONFIG = {
        selectClass: '.select2',
        modalId: '#tambah-tim_teknisi',
        formId: '#form-tambah-tim_teknisi',
        totalAnggota: 8
    };
    
    // Generate selectors array
    const selectors = Array.from({length: CONFIG.totalAnggota}, (_, i) => `#anggota${i + 1}`);
    
    /**
     * Tim Teknisi Selection Manager
     * Professional class-based approach for managing team member selection
     */
    class TimTeknisiManager {
        constructor() {
            this.selectedValues = new Map(); // Track selected values with their selectors
            this.isInitialized = false;
            this.init();
        }
        
        /**
         * Initialize the manager
         */
        init() {
            this.initializeSelect2();
            this.bindEvents();
            this.isInitialized = true;
            console.log('TimTeknisiManager initialized successfully');
        }
        
        /**
         * Initialize Select2 components
         */
        initializeSelect2() {
            $(CONFIG.selectClass).select2({
                width: '100%',
                allowClear: true,
                placeholder: 'Pilih teknisi...',
                escapeMarkup: function(markup) { return markup; },
                dropdownParent: $(CONFIG.modalId)
            });
        }
        
        /**
         * Bind all necessary events
         */
        bindEvents() {
            // Bind change events to all selectors
            selectors.forEach(selector => {
                $(document).on('change', selector, (e) => {
                    this.handleSelectionChange(selector, $(e.target).val());
                });
            });
            
            // Modal events
            $(CONFIG.modalId).on('show.bs.modal', () => {
                // Configure modal security when modal is about to show
                setTimeout(() => {
                    $(CONFIG.modalId).data('bs.modal').options.backdrop = 'static';
                    $(CONFIG.modalId).data('bs.modal').options.keyboard = false;
                }, 50);
                this.resetForm();
            });
            $(CONFIG.modalId + ' .close, ' + CONFIG.modalId + ' [data-dismiss="modal"]').on('click', () => this.resetForm());
            
            // Form submission
            $(CONFIG.formId).on('submit', (e) => this.handleFormSubmit(e));
        }
        
        /**
         * Handle selection change for a specific selector
         * @param {string} selector - The selector that changed
         * @param {string} newValue - The new selected value
         */
        handleSelectionChange(selector, newValue) {
            console.log(`Selection changed: ${selector} = ${newValue}`);
            
            // Remove old selection if exists
            if (this.selectedValues.has(selector)) {
                const oldValue = this.selectedValues.get(selector);
                this.selectedValues.delete(selector);
                console.log(`Removed old selection: ${selector} = ${oldValue}`);
            }
            
            // Add new selection if not empty
            if (newValue && newValue !== '') {
                this.selectedValues.set(selector, newValue);
                console.log(`Added new selection: ${selector} = ${newValue}`);
            }
            
            // Update all disabled options
            this.updateDisabledOptions();
            
            // Show current state for debugging
            this.logCurrentState();
        }
        
        /**
         * Update disabled options across all selects
         */
        updateDisabledOptions() {
            console.log('Updating disabled options...');
            
            const allSelectedValues = Array.from(this.selectedValues.values());
            console.log('Currently selected values:', allSelectedValues);
            
            selectors.forEach(selector => {
                const currentValue = this.selectedValues.get(selector) || '';
                const $select = $(selector);
                
                // Enable all options first
                $select.find('option').prop('disabled', false);
                
                // Disable options that are selected in other selects
                allSelectedValues.forEach(selectedValue => {
                    if (selectedValue !== currentValue && selectedValue !== '') {
                        $select.find(`option[value="${selectedValue}"]`).prop('disabled', true);
                        console.log(`Disabled option "${selectedValue}" in ${selector}`);
                    }
                });
            });
            
            // Refresh Select2 displays
            this.refreshSelect2();
        }
        
        /**
         * Refresh all Select2 instances
         */
        refreshSelect2() {
            $(CONFIG.selectClass).each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).trigger('change.select2');
                }
            });
        }
        
        /**
         * Reset the form and clear all selections
         */
        resetForm() {
            console.log('Resetting form...');
            
            // Clear internal state
            this.selectedValues.clear();
            
            // Reset HTML form
            $(CONFIG.formId)[0].reset();
            
            // Clear all Select2 selections
            selectors.forEach(selector => {
                $(selector).val(null).trigger('change');
            });
            
            // Enable all options
            $(CONFIG.selectClass + ' option').prop('disabled', false);
            
            // Refresh Select2
            this.refreshSelect2();
            
            console.log('Form reset completed');
        }
        
        /**
         * Handle form submission with validation
         * @param {Event} e - Submit event
         */
        handleFormSubmit(e) {
            console.log('Form submission started...');
            
            const selectedValues = Array.from(this.selectedValues.values());
            const uniqueValues = [...new Set(selectedValues)];
            
            // Check for duplicates
            if (selectedValues.length !== uniqueValues.length) {
                e.preventDefault();
                
                // Find duplicates for better error message
                const duplicates = selectedValues.filter((value, index) => 
                    selectedValues.indexOf(value) !== index
                );
                
                const errorMsg = `Duplikasi teknisi ditemukan: ${duplicates.join(', ')}.\nSetiap teknisi hanya boleh dipilih sekali!`;
                
                alert(errorMsg);
                console.error('Form submission blocked due to duplicates:', duplicates);
                
                // Highlight duplicate fields (optional enhancement)
                this.highlightDuplicateFields(duplicates);
                
                return false;
            }
            
            console.log('Form validation passed, submitting...');
            return true;
        }
        
        /**
         * Highlight fields with duplicate values
         * @param {Array} duplicates - Array of duplicate values
         */
        highlightDuplicateFields(duplicates) {
            // Remove existing highlights
            $('.has-error').removeClass('has-error');
            
            selectors.forEach(selector => {
                const value = $(selector).val();
                if (duplicates.includes(value)) {
                    $(selector).closest('.form-group').addClass('has-error');
                }
            });
            
            // Remove highlights after 3 seconds
            setTimeout(() => {
                $('.has-error').removeClass('has-error');
            }, 3000);
        }
        
        /**
         * Log current state for debugging
         */
        logCurrentState() {
            console.log('=== Current State ===');
            console.log('Selected values map:', Object.fromEntries(this.selectedValues));
            console.log('Total selections:', this.selectedValues.size);
            console.log('==================');
        }
        
        /**
         * Get current selections as array
         * @returns {Array} Array of selected values
         */
        getCurrentSelections() {
            return Array.from(this.selectedValues.values());
        }
        
        /**
         * Check if a value is already selected
         * @param {string} value - Value to check
         * @returns {boolean} True if already selected
         */
        isValueSelected(value) {
            return Array.from(this.selectedValues.values()).includes(value);
        }
    }
    
    // Initialize the manager
    window.timTeknisiManager = new TimTeknisiManager();
    
    // Export for debugging purposes
    window.debugTimTeknisi = () => {
        console.log('=== Debug Info ===');
        window.timTeknisiManager.logCurrentState();
        console.log('Selectors:', selectors);
        console.log('Configuration:', CONFIG);
    };
    
    console.log('Tim Teknisi system loaded successfully. Use debugTimTeknisi() for debugging.');
});
</script>

<!-- Additional CSS for visual feedback -->
<style>
.has-error .form-control {
    border-color: #a94442;
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 6px #ce8483;
}
.has-error .input-group-addon {
    background-color: #f2dede;
    border-color: #a94442;
    color: #a94442;
}
</style>
