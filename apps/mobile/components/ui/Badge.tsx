import { View, Text, StyleSheet, ViewStyle } from 'react-native'
import { Colors } from '@/constants/colors'

type BadgeVariant = 'primary' | 'success' | 'warning' | 'error' | 'gray' | 'info'

interface BadgeProps {
  label: string
  variant?: BadgeVariant
  size?: 'sm' | 'md'
  style?: ViewStyle
}

const variantColors: Record<BadgeVariant, { bg: string; text: string }> = {
  primary: { bg: Colors.primary[100], text: Colors.primary[700] },
  success: { bg: '#D1FAE5', text: '#065F46' },
  warning: { bg: '#FEF3C7', text: '#92400E' },
  error: { bg: '#FEE2E2', text: '#991B1B' },
  gray: { bg: Colors.gray[100], text: Colors.gray[700] },
  info: { bg: '#DBEAFE', text: '#1E40AF' },
}

export default function Badge({ label, variant = 'primary', size = 'sm', style }: BadgeProps) {
  const colors = variantColors[variant]

  return (
    <View
      style={[
        styles.badge,
        { backgroundColor: colors.bg },
        size === 'md' && styles.badgeMd,
        style,
      ]}
    >
      <Text
        style={[
          styles.text,
          { color: colors.text },
          size === 'md' && styles.textMd,
        ]}
      >
        {label}
      </Text>
    </View>
  )
}

const styles = StyleSheet.create({
  badge: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 6,
    alignSelf: 'flex-start',
  },
  badgeMd: {
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 8,
  },
  text: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 12,
  },
  textMd: {
    fontSize: 14,
  },
})
