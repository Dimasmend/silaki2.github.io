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
        <div class="well" style="max-height: 300px; overflow-y: auto; overflow-x: hidden; padding: 15px; margin: 0 -10px;">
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
              <div class="col-md-8 col-sm-8 col-xs-12" style="margin-bottom: 8px;">
                <div class="checkbox">
                  <label style="font-weight: normal; cursor: pointer; padding: 8px 12px; border-radius: 3px; transition: background-color 0.2s; display: block; margin: 0;" 
                         onmouseover="this.style.backgroundColor='#f5f5f5'" 
                         onmouseout="this.style.backgroundColor='transparent'">
                    <input type="checkbox" 
                           name="anggota[]" 
                           value="<?= $teknisi->id ?>" 
                           class="update-anggota-checkbox"
                           data-nama="<?= htmlspecialchars($teknisi->nama) ?>"
                           <?= $isChecked ?>
                           id="update-anggota-<?= $teknisi->id ?>"
                           style="margin-right: 8px;">
                    <span><?= htmlspecialchars($teknisi->nama) ?></span>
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
            
            // Collect form data before submission
            this.collectFormData();
            
            console.log('Update form validation passed, submitting...');
            return true;
        }
        
        /**
         * Collect form data for submission
         * Ensures all selected checkboxes are properly included
         */
        collectFormData() {
            // Ensure all selected members have their checkboxes checked
            this.selectedMembers.forEach(memberId => {
                $(`#update-anggota-${memberId}`).prop('checked', true);
            });
            
            // Uncheck any that aren't in selectedMembers
            $(UPDATE_CONFIG.checkboxClass).each(function() {
                const memberId = $(this).val();
                if (!window.timTeknisiUpdateChecklistManager.selectedMembers.has(memberId)) {
                    $(this).prop('checked', false);
                }
            });
            
            console.log('Form data collected. Selected checkboxes:', 
                $(UPDATE_CONFIG.checkboxClass + ':checked').map(function() { 
                    return $(this).val(); 
                }).get()
            );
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
         * Reset form state
         */
        resetForm() {
            this.selectedMembers.clear();
            this.memberNames.clear();
            this.originalMembers.clear();
            $(UPDATE_CONFIG.checkboxClass).prop('checked', false);
            this.updateDisplay();
            this.validateSelection();
            console.log('Update form reset completed');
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
