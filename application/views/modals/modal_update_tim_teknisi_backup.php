<div class="container-fluid">
  <div class="well">
    <div class="form-msg"></div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h3 class="text-center mb-4">Update Data Tim Teknisi</h3>

    <form id="form-update-tim_teknisi" method="POST" class="px-3">
      <!-- Hidden ID -->
      <input type="hidden" name="id" value="<?= $dataTim_Teknisi->id ?>">
      
      <!-- Nama Tim -->
      <div class="form-group">
        <label for="updateNamaTim">Nama Tim</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
          <input type="text" class="form-control" placeholder="Nama Tim" name="nama" id="updateNamaTim" value="<?= $dataTim_Teknisi->nama ?>" required >
        </div>
      </div>

      <!-- Pilih Anggota Tim dengan Checklist -->
      <div class="form-group">
        <label>Pilih Anggota Tim <span class="text-danger">*</span></label>
        <div class="well" style="max-height: 300px; overflow-y: auto; padding: 10px;">
          <!-- Check All / Uncheck All -->
          <div class="row" style="margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
            <div class="col-xs-12">
              <button type="button" id="updateCheckAll" class="btn btn-sm btn-success" style="margin-right: 5px;">
                <i class="glyphicon glyphicon-check"></i> Pilih Semua
              </button>
              <button type="button" id="updateUncheckAll" class="btn btn-sm btn-warning">
                <i class="glyphicon glyphicon-unchecked"></i> Batal Pilih Semua
              </button>
              <span class="text-info pull-right" id="updateSelectedCount">Terpilih: 0</span>
            </div>
          </div>
          
          <!-- Checklist Anggota -->
          <div class="row" id="updateAnggotaChecklistContainer">
            <?php 
            // Get current anggota from object
            $currentAnggota = array();
            if(isset($dataTim_Teknisi->anggota) && is_array($dataTim_Teknisi->anggota)) {
                $currentAnggota = array_column($dataTim_Teknisi->anggota, 'teknisi_id');
            } else {
                // Fallback for old structure (anggota1-8)
                for($i = 1; $i <= 8; $i++) {
                    $anggotaField = 'anggota' . $i;
                    if(isset($dataTim_Teknisi->$anggotaField) && !empty($dataTim_Teknisi->$anggotaField)) {
                        $currentAnggota[] = $dataTim_Teknisi->$anggotaField;
                    }
                }
            }
            
            foreach($dataTeknisi as $index => $teknisi): 
                $isChecked = in_array($teknisi->id, $currentAnggota) ? 'checked' : '';
            ?>
              <div class="col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 8px;">
                <div class="checkbox">
                  <label style="font-weight: normal; cursor: pointer; padding: 5px; border-radius: 3px; transition: background-color 0.2s;" 
                         onmouseover="this.style.backgroundColor='#f5f5f5'" 
                         onmouseout="this.style.backgroundColor='transparent'">
                    <input type="checkbox" 
                           name="anggota[]" 
                           value="<?= $teknisi->id ?>" 
                           class="update-anggota-checkbox"
                           data-nama="<?= htmlspecialchars($teknisi->nama) ?>"
                           <?= $isChecked ?>>
                    <span style="margin-left: 5px;"><?= htmlspecialchars($teknisi->nama) ?></span>
                  </label>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        
        <!-- Pesan validasi -->
        <div id="update-anggota-validation" class="text-danger" style="display: none; margin-top: 5px;">
          <i class="glyphicon glyphicon-exclamation-sign"></i> 
          Minimal harus memilih 1 anggota tim!
        </div>
      </div>

      <!-- Tombol -->
      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-primary btn-block" id="updateSubmitBtn">
          <i class="glyphicon glyphicon-ok"></i> Update Data
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Javascript Update Checklist Manager -->
<script type="text/javascript">
$(document).ready(function() {
    'use strict';
    
    // Configuration for update modal
    const UPDATE_CONFIG = {
        modalId: '#update-tim_teknisi',
        formId: '#form-update-tim_teknisi',
        checkboxClass: '.update-anggota-checkbox',
        checkAllBtn: '#updateCheckAll',
        uncheckAllBtn: '#updateUncheckAll',
        selectedCountDisplay: '#updateSelectedCount',
        validationMsg: '#update-anggota-validation',
        submitBtn: '#updateSubmitBtn'
    };
    
    /**
     * Tim Teknisi Update Checklist Manager
     * Professional class for managing team member selection with checklist in update modal
     */
    class TimTeknisiUpdateChecklistManager {
        constructor() {
            this.selectedMembers = new Set(); // Track selected member IDs
            this.memberNames = new Map(); // Map ID to name for display
            this.originalMembers = new Set(); // Track original selections for comparison
            this.isInitialized = false;
            this.init();
        }
        
        /**
         * Initialize the manager
         */
        init() {
            this.bindEvents();
            this.loadCurrentSelections();
            this.updateDisplay();
            this.isInitialized = true;
            console.log('TimTeknisiUpdateChecklistManager initialized successfully');
        }
        
        /**
         * Load current selections from pre-checked checkboxes
         */
        loadCurrentSelections() {
            $(UPDATE_CONFIG.checkboxClass + ':checked').each((index, checkbox) => {
                const $checkbox = $(checkbox);
                const memberId = $checkbox.val();
                const memberName = $checkbox.data('nama');
                
                this.selectedMembers.add(memberId);
                this.memberNames.set(memberId, memberName);
                this.originalMembers.add(memberId);
            });
            
            console.log('Loaded current selections:', Array.from(this.selectedMembers));
        }
        
        /**
         * Bind all necessary events
         */
        bindEvents() {
            // Checkbox change events
            $(document).on('change', UPDATE_CONFIG.checkboxClass, (e) => {
                this.handleCheckboxChange(e);
            });
            
            // Check All button
            $(UPDATE_CONFIG.checkAllBtn).on('click', () => {
                this.checkAll();
            });
            
            // Uncheck All button  
            $(UPDATE_CONFIG.uncheckAllBtn).on('click', () => {
                this.uncheckAll();
            });
            
            // Modal events
            $(UPDATE_CONFIG.modalId).on('shown.bs.modal', () => {
                // Reinitialize when modal is fully shown
                setTimeout(() => {
                    this.loadCurrentSelections();
                    this.updateDisplay();
                    this.validateSelection();
                }, 100);
            });
            
            // Form submission
            $(UPDATE_CONFIG.formId).on('submit', (e) => {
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
            $(UPDATE_CONFIG.checkboxClass).each((index, checkbox) => {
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
            console.log('All members selected for update');
        }
        
        /**
         * Uncheck all checkboxes
         */
        uncheckAll() {
            $(UPDATE_CONFIG.checkboxClass).prop('checked', false);
            this.selectedMembers.clear();
            this.memberNames.clear();
            
            this.updateDisplay();
            this.validateSelection();
            console.log('All members unselected for update');
        }
        
        /**
         * Update selected count display
         */
        updateDisplay() {
            const count = this.selectedMembers.size;
            $(UPDATE_CONFIG.selectedCountDisplay).text(`Terpilih: ${count}`);
            
            // Update button states
            const totalCheckboxes = $(UPDATE_CONFIG.checkboxClass).length;
            const allChecked = count === totalCheckboxes;
            const noneChecked = count === 0;
            
            $(UPDATE_CONFIG.checkAllBtn).prop('disabled', allChecked);
            $(UPDATE_CONFIG.uncheckAllBtn).prop('disabled', noneChecked);
        }
        
        /**
         * Validate selection (minimum 1 member)
         */
        validateSelection() {
            const isValid = this.selectedMembers.size > 0;
            
            if (isValid) {
                $(UPDATE_CONFIG.validationMsg).hide();
                $(UPDATE_CONFIG.submitBtn).removeClass('disabled').prop('disabled', false);
            } else {
                $(UPDATE_CONFIG.validationMsg).show();
                $(UPDATE_CONFIG.submitBtn).addClass('disabled').prop('disabled', true);
            }
            
            return isValid;
        }
        
        /**
         * Handle form submission with validation
         * @param {Event} e - Submit event
         */
        handleFormSubmit(e) {
            console.log('Update form submission started...');
            
            // Validate selection
            if (!this.validateSelection()) {
                e.preventDefault();
                
                // Show error message
                $(UPDATE_CONFIG.validationMsg).show().effect('shake', {times: 2}, 300);
                
                // Scroll to validation message
                $('html, body').animate({
                    scrollTop: $(UPDATE_CONFIG.validationMsg).offset().top - 100
                }, 500);
                
                console.error('Update form submission blocked: No members selected');
                return false;
            }
            
            // Log selected members for debugging
            console.log('Update selected members:', {
                ids: Array.from(this.selectedMembers),
                names: Array.from(this.memberNames.values()),
                count: this.selectedMembers.size,
                original: Array.from(this.originalMembers),
                hasChanges: !this.arraysEqual(Array.from(this.selectedMembers), Array.from(this.originalMembers))
            });
            
            console.log('Update form validation passed, submitting...');
            return true;
        }
        
        /**
         * Check if two arrays are equal
         * @param {Array} arr1 - First array
         * @param {Array} arr2 - Second array
         * @returns {boolean} True if arrays are equal
         */
        arraysEqual(arr1, arr2) {
            if (arr1.length !== arr2.length) return false;
            const sorted1 = [...arr1].sort();
            const sorted2 = [...arr2].sort();
            return sorted1.every((val, index) => val === sorted2[index]);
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
                map: Object.fromEntries(this.memberNames),
                hasChanges: !this.arraysEqual(Array.from(this.selectedMembers), Array.from(this.originalMembers))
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
            console.log('=== Update Checklist State ===');
            console.log('Selected members:', this.getCurrentSelections());
            console.log('Is valid:', this.validateSelection());
            console.log('============================');
        }
    }
    
    // Initialize the update manager
    window.timTeknisiUpdateChecklistManager = new TimTeknisiUpdateChecklistManager();
    
    // Export for debugging purposes
    window.debugTimTeknisiUpdateChecklist = () => {
        console.log('=== Update Debug Info ===');
        window.timTeknisiUpdateChecklistManager.logCurrentState();
        console.log('Configuration:', UPDATE_CONFIG);
    };
    
    console.log('Tim Teknisi Update Checklist system loaded successfully. Use debugTimTeknisiUpdateChecklist() for debugging.');
});
</script>

<!-- Additional CSS for enhanced UI (reuse from add modal) -->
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

#updateAnggotaChecklistContainer .checkbox label:hover {
    background-color: #f5f5f5;
}

#updateSubmitBtn.disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#updateSelectedCount {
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
            <select name="anggota2" id="updateAnggota2" class="form-control select2-update">
            <option value="">-- Pilih Anggota 2 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota2) && $dataTim_Teknisi->anggota2 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Anggota 3-8 dalam grid 2 kolom -->
    <!-- Anggota 3 & 4 dalam satu baris -->
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="updateAnggota3">Anggota 3</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota3" id="updateAnggota3" class="form-control select2-update">
            <option value="">-- Pilih Anggota 3 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota3) && $dataTim_Teknisi->anggota3 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="form-group">
          <label for="updateAnggota4">Anggota 4</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota4" id="updateAnggota4" class="form-control select2-update">
            <option value="">-- Pilih Anggota 4 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota4) && $dataTim_Teknisi->anggota4 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Anggota 5 & 6 dalam satu baris -->
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="updateAnggota5">Anggota 5</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota5" id="updateAnggota5" class="form-control select2-update">
            <option value="">-- Pilih Anggota 5 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota5) && $dataTim_Teknisi->anggota5 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="form-group">
          <label for="updateAnggota6">Anggota 6</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota6" id="updateAnggota6" class="form-control select2-update">
            <option value="">-- Pilih Anggota 6 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota6) && $dataTim_Teknisi->anggota6 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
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
          <label for="updateAnggota7">Anggota 7</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota7" id="updateAnggota7" class="form-control select2-update">
            <option value="">-- Pilih Anggota 7 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota7) && $dataTim_Teknisi->anggota7 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="form-group">
          <label for="updateAnggota8">Anggota 8</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
            <select name="anggota8" id="updateAnggota8" class="form-control select2-update">
            <option value="">-- Pilih Anggota 8 --</option>
            <?php foreach($dataTeknisi as $teknisi): ?>
              <?php 
                $selected = '';
                if(isset($dataTim_Teknisi->anggota8) && $dataTim_Teknisi->anggota8 == $teknisi->id) {
                $selected = 'selected';
                }
              ?>
              <option value="<?= $teknisi->id ?>" <?= $selected ?>><?= $teknisi->nama ?></option>
            <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>


      <!-- Tombol -->
      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-primary btn-block">
          <i class="glyphicon glyphicon-ok"></i> Update Data
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Javascript Select2 for Update Modal -->
<script type="text/javascript">
$(document).ready(function() {
    'use strict';
    
    // Configuration for Update Modal
    const UPDATE_CONFIG = {
        selectClass: '.select2-update',
        modalId: '#update-tim_teknisi',
        formId: '#form-update-tim_teknisi',
        totalAnggota: 8
    };
    
    // Generate selectors array for update
    const updateSelectors = Array.from({length: UPDATE_CONFIG.totalAnggota}, (_, i) => `#updateAnggota${i + 1}`);
    
    /**
     * Tim Teknisi Update Manager
     * Professional class for managing team member selection in update modal
     */
    class TimTeknisiUpdateManager {
        constructor() {
            this.selectedValues = new Map(); // Track selected values with their selectors
            this.initialValues = new Map();  // Track initial values from database
            this.isInitialized = false;
            this.init();
        }
        
        /**
         * Initialize the manager
         */
        init() {
            this.initializeSelect2();
            this.loadInitialData();
            this.bindEvents();
            this.isInitialized = true;
            console.log('TimTeknisiUpdateManager initialized successfully');
        }
        
        /**
         * Initialize Select2 components
         */
        initializeSelect2() {
            $(UPDATE_CONFIG.selectClass).select2({
                width: '100%',
                allowClear: true,
                placeholder: 'Pilih teknisi...',
                escapeMarkup: function(markup) { return markup; },
                dropdownParent: $(UPDATE_CONFIG.modalId)
            });
        }
        
        /**
         * Load initial data from database and setup state
         */
        loadInitialData() {
            console.log('Loading initial data from database...');
            
            updateSelectors.forEach(selector => {
                const $select = $(selector);
                const selectedValue = $select.val();
                
                if (selectedValue && selectedValue !== '') {
                    this.selectedValues.set(selector, selectedValue);
                    this.initialValues.set(selector, selectedValue);
                    console.log(`Loaded from DB: ${selector} = ${selectedValue}`);
                }
            });
            
            // Initial update of disabled options based on loaded data
            this.updateDisabledOptions();
            
            console.log('Initial data loaded:', Object.fromEntries(this.selectedValues));
        }
        
        /**
         * Bind all necessary events
         */
        bindEvents() {
            // Bind change events to all selectors
            updateSelectors.forEach(selector => {
                $(document).on('change', selector, (e) => {
                    this.handleSelectionChange(selector, $(e.target).val());
                });
            });
            
            // Modal events
            $(UPDATE_CONFIG.modalId).on('show.bs.modal', () => {
                // Reload initial data when modal opens
                setTimeout(() => {
                    this.loadInitialData();
                }, 100);
            });
            
            $(UPDATE_CONFIG.modalId).on('hidden.bs.modal', () => {
                this.cleanupForm();
            });
            
            // Form submission
            $(UPDATE_CONFIG.formId).on('submit', (e) => this.handleFormSubmit(e));
        }
        
        /**
         * Handle selection change for a specific selector
         * @param {string} selector - The selector that changed
         * @param {string} newValue - The new selected value
         */
        handleSelectionChange(selector, newValue) {
            console.log(`Update selection changed: ${selector} = ${newValue}`);
            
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
            console.log('Updating disabled options for update modal...');
            
            const allSelectedValues = Array.from(this.selectedValues.values());
            console.log('Currently selected values:', allSelectedValues);
            
            updateSelectors.forEach(selector => {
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
            $(UPDATE_CONFIG.selectClass).each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).trigger('change.select2');
                }
            });
        }
        
        /**
         * Clean up form state
         */
        cleanupForm() {
            console.log('Cleaning up update form...');
            
            // Reset disabled options
            $(UPDATE_CONFIG.selectClass + ' option').prop('disabled', false);
            
            // Refresh Select2
            this.refreshSelect2();
        }
        
        /**
         * Handle form submission with validation
         * @param {Event} e - Submit event
         */
        handleFormSubmit(e) {
            console.log('Update form submission started...');
            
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
                console.error('Update form submission blocked due to duplicates:', duplicates);
                
                // Highlight duplicate fields
                this.highlightDuplicateFields(duplicates);
                
                return false;
            }
            
            console.log('Update form validation passed, submitting...');
            return true;
        }
        
        /**
         * Highlight fields with duplicate values
         * @param {Array} duplicates - Array of duplicate values
         */
        highlightDuplicateFields(duplicates) {
            // Remove existing highlights
            $('.has-error').removeClass('has-error');
            
            updateSelectors.forEach(selector => {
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
            console.log('=== Update Modal Current State ===');
            console.log('Selected values map:', Object.fromEntries(this.selectedValues));
            console.log('Initial values map:', Object.fromEntries(this.initialValues));
            console.log('Total selections:', this.selectedValues.size);
            console.log('================================');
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
        
        /**
         * Get changes from initial state
         * @returns {Object} Object containing changed fields
         */
        getChanges() {
            const changes = {};
            updateSelectors.forEach(selector => {
                const currentValue = this.selectedValues.get(selector) || '';
                const initialValue = this.initialValues.get(selector) || '';
                
                if (currentValue !== initialValue) {
                    changes[selector] = {
                        from: initialValue,
                        to: currentValue
                    };
                }
            });
            return changes;
        }
    }
    
    // Initialize the update manager
    window.timTeknisiUpdateManager = new TimTeknisiUpdateManager();
    
    // Export for debugging purposes
    window.debugTimTeknisiUpdate = () => {
        console.log('=== Update Debug Info ===');
        window.timTeknisiUpdateManager.logCurrentState();
        console.log('Changes:', window.timTeknisiUpdateManager.getChanges());
        console.log('Update Selectors:', updateSelectors);
        console.log('Update Configuration:', UPDATE_CONFIG);
    };
    
    console.log('Tim Teknisi Update system loaded successfully. Use debugTimTeknisiUpdate() for debugging.');
    
    // Modal configuration
    $(UPDATE_CONFIG.modalId).modal({
        backdrop: 'static',    // Tidak bisa ditutup dengan klik di luar modal
        keyboard: false        // Tidak bisa ditutup dengan tombol ESC
    });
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
