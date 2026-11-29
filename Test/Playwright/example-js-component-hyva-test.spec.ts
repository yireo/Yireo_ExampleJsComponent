import {test, HYVA_THEME} from './lib/example-js-component';
import {defineExampleJsComponentTests} from './lib/example-js-component-tests';

test.describe('Example JS component (Hyva)', function () {
    defineExampleJsComponentTests(HYVA_THEME);
});
