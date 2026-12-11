/**
 * Shared preference and filter-state helpers for view_items AMD modules.
 *
 * @module     block_exaport/prefs
 * @copyright  2026 gtn gmbh
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/ajax'], function(Ajax) {
    var STORAGE_KEY = 'exaport_filters';

    /**
     * Save a user preference in the background.
     *
     * @param {string} name
     * @param {string|number} value
     */
    function savePreference(name, value) {
        Ajax.call([{
            methodname: 'core_user_set_user_preferences',
            args: {
                preferences: [{
                    name: 'block_exaport_' + name,
                    value: String(value)
                }]
            }
        }]);
    }

    /**
     * Store filter state in sessionStorage.
     *
     * @param {Object} state
     * @param {string} [scope] Scope for state that should only be restored at a particular destination.
     */
    function saveFilterStateToSession(state, scope = '') {
        if (state && Object.keys(state).length > 0) {
            try {
                sessionStorage.setItem(scope ? STORAGE_KEY + ':' + scope : STORAGE_KEY, JSON.stringify(state));
            } catch (e) {
                // Navigation can still proceed when browser storage is unavailable.
            }
        }
    }

    /**
     * Restore filter state from sessionStorage and remove it.
     *
     * @param {string} [scope] Scope used when the transient state was saved.
     * @return {?Object}
     */
    function restoreFilterStateFromSession(scope = '') {
        try {
            var key = scope ? STORAGE_KEY + ':' + scope : STORAGE_KEY;
            var saved = sessionStorage.getItem(key);
            if (!saved) {
                return null;
            }
            sessionStorage.removeItem(key);
            return JSON.parse(saved);
        } catch (e) {
            return null;
        }
    }

    return {
        savePreference: savePreference,
        saveFilterStateToSession: saveFilterStateToSession,
        restoreFilterStateFromSession: restoreFilterStateFromSession
    };
});
