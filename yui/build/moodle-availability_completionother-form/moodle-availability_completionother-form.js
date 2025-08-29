YUI.add('moodle-availability_completionother-form', function (Y, NAME) {

// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/* eslint-disable camelcase */
/**
 * JavaScript for form editing conditions.
 *
 * @module moodle-availability_completionother-form
 */
M.availability_completionother = M.availability_completionother || {};

/**
 * @class M.availability_completionother.form
 *
 * @extends M.core_availability.plugin
 */
M.availability_completionother.form = Y.Object(M.core_availability.plugin);

/**
 * Gets a YUI node representing the controls for this plugin on the form.
 *
 * @param {Object} json
 * @return {Y.Node} YUI node
 */
M.availability_completionother.form.getNode = function(json) {
    var html = '<input type="text" name="cm">';
    html += '<label><span class="accesshide">' + M.util.get_string('label_completion', 'availability_completionother') +
            ' </span><select class="form-select" ' +
                            'name="e" title="' + M.util.get_string('label_completion', 'availability_completionother') + '">' +
            '<option value="1">' + M.util.get_string('option_complete', 'availability_completionother') + '</option>' +
            '<option value="0">' + M.util.get_string('option_incomplete', 'availability_completionother') + '</option>' +
            '<option value="2">' + M.util.get_string('option_pass', 'availability_completionother') + '</option>' +
            '<option value="3">' + M.util.get_string('option_fail', 'availability_completionother') + '</option>' +
            '</select></label></span>';
    var node = Y.Node.create('<span class="form-inline availability_completionother">' + html + '</span>');

    node.one('input[name=cm]').set('value', json.cm !== undefined ? '' + json.cm : '');
    node.one('select[name=e]').set('value', json.e !== undefined ? '' + json.e : '1');

    // Add event handlers, save on each change (first time only).
    if (!M.availability_completionother.form.addedEvents) {
        M.availability_completionother.form.addedEvents = true;

        var root = Y.one('.availability-field');
        root.delegate('valuechange', function() {
            M.core_availability.form.update();
        }, '.availability_completionother input[name=cm]');
        root.delegate('valuechange', function() {
            M.core_availability.form.update();
        }, '.availability_completionother select[name=e]');
    }
    return node;
};

/**
 * Fills in the value from this plugin's controls into a value object,
 * which will later be converted to JSON and stored in the form field.
 *
 * Must be implemented by sub-object; default throws an exception.
 *
 * @method fillValue
 * @param {Object} value Value object (to be written to)
 * @param {Y.Node} node YUI node (same one returned from getNode)
 */
M.availability_completionother.form.fillValue = function(value, node) {
    value.cm = node.one('input[name=cm]').get('value');
    value.e = node.one('select[name=e]').get('value');
};


}, '@VERSION@', {"requires": ["base", "node", "event", "moodle-core_availability-form"]});
