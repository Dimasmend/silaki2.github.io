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
        <div class="well" style="max-height: 300px; overflow-y: auto; overflow-x: hidden; padding: 15px; margin: 0 -10px;">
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
              <div class="col-md-8 col-sm-8 col-xs-12" style="margin-bottom: 8px;">
                <div class="checkbox">
                  <label style="font-weight: normal; cursor: pointer; padding: 8px 12px; border-radius: 3px; transition: background-color 0.2s; display: block; margin: 0;" 
                         onmouseover="this.style.backgroundColor='#f5f5f5'" 
                         onmouseout="this.style.backgroundColor='transparent'">
                    <input type="checkbox" 
                           name="anggota[]" 
                           value="<?= $teknisi->id ?>" 
                           class="anggota-checkbox"
                           data-nama="<?= htmlspecialchars($teknisi->nama) ?>"
                           style="margin-right: 8px;">
                    <span><?= htmlspecialchars($teknisi->nama) ?></span>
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
