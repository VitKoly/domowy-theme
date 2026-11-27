import postcssPresetEnv from 'postcss-preset-env';
import autoprefixer from 'autoprefixer';
import cssnano from 'cssnano';

const isProd = process.env.NODE_ENV === 'production';

export default {
  plugins: [
    postcssPresetEnv({ stage: 2, features: { 'nesting-rules': false }, autoprefixer: false }),
    autoprefixer(),
    ...(isProd ? [cssnano({ preset: ['default', { discardComments: { removeAll: true } }] })] : []),
  ],
};
