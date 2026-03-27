// @ts-check
import withNuxt from './.nuxt/eslint.config.mjs'
import prettierConfig from 'eslint-config-prettier'

export default withNuxt(
  {
    rules: {
      // TypeScript - strict
      '@typescript-eslint/no-explicit-any': 'error',
      '@typescript-eslint/no-unused-vars': [
        'error',
        {
          argsIgnorePattern: '^_',
          varsIgnorePattern: '^_',
          caughtErrorsIgnorePattern: '^_',
        },
      ],
      '@typescript-eslint/no-extraneous-class': 'off',

      // Vue - strict, de Nuxt-kompatibilis kivételekkel
      'vue/multi-word-component-names': 'off',
      'vue/no-multiple-template-root': 'off',
      'vue/no-mutating-props': 'error',

      // Általános kódminőség
      'no-console': 'warn',
      'no-debugger': 'error',
      'no-useless-catch': 'error',
      'prefer-const': 'error',
      'no-var': 'error',
    },
  },
  // Prettier - utolsóként, hogy felülírja a formázási szabályokat
  prettierConfig
)
