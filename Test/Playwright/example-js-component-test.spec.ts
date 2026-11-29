import {test, LUMA_THEME} from './lib/example-js-component';
import {defineExampleJsComponentTests} from './lib/example-js-component-tests';

test.describe('Example JS component (Luma)', function () {
    defineExampleJsComponentTests(LUMA_THEME);
});
