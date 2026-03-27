import { Pressable, Text, ActivityIndicator, StyleSheet, ViewStyle, TextStyle } from 'react-native'
import { Colors } from '@/constants/colors'

type Variant = 'primary' | 'secondary' | 'outline' | 'ghost' | 'error'

interface ButtonProps {
  title: string
  onPress: () => void
  variant?: Variant
  disabled?: boolean
  loading?: boolean
  fullWidth?: boolean
  size?: 'sm' | 'md' | 'lg'
  style?: ViewStyle
}

const variantStyles: Record<Variant, { container: ViewStyle; text: TextStyle; pressedBg: string }> = {
  primary: {
    container: { backgroundColor: Colors.primary.DEFAULT },
    text: { color: Colors.white },
    pressedBg: Colors.primary[600],
  },
  secondary: {
    container: { backgroundColor: Colors.gray[800] },
    text: { color: Colors.white },
    pressedBg: Colors.gray[900],
  },
  outline: {
    container: { backgroundColor: 'transparent', borderWidth: 1.5, borderColor: Colors.primary.DEFAULT },
    text: { color: Colors.primary.DEFAULT },
    pressedBg: Colors.primary[50],
  },
  ghost: {
    container: { backgroundColor: 'transparent' },
    text: { color: Colors.primary.DEFAULT },
    pressedBg: Colors.gray[100],
  },
  error: {
    container: { backgroundColor: Colors.error },
    text: { color: Colors.white },
    pressedBg: '#DC2626',
  },
}

const sizeStyles: Record<'sm' | 'md' | 'lg', { padding: ViewStyle; fontSize: number }> = {
  sm: { padding: { paddingHorizontal: 16, paddingVertical: 8 }, fontSize: 14 },
  md: { padding: { paddingHorizontal: 24, paddingVertical: 12 }, fontSize: 16 },
  lg: { padding: { paddingHorizontal: 32, paddingVertical: 16 }, fontSize: 18 },
}

export default function Button({
  title,
  onPress,
  variant = 'primary',
  disabled = false,
  loading = false,
  fullWidth = false,
  size = 'md',
  style,
}: ButtonProps) {
  const v = variantStyles[variant]
  const s = sizeStyles[size]

  return (
    <Pressable
      onPress={onPress}
      disabled={disabled || loading}
      style={({ pressed }) => [
        styles.base,
        v.container,
        s.padding,
        fullWidth && styles.fullWidth,
        pressed && { backgroundColor: v.pressedBg },
        disabled && styles.disabled,
        style,
      ]}
    >
      {loading ? (
        <ActivityIndicator color={v.text.color} size="small" />
      ) : (
        <Text style={[styles.text, v.text, { fontSize: s.fontSize }]}>{title}</Text>
      )}
    </Pressable>
  )
}

const styles = StyleSheet.create({
  base: {
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    flexDirection: 'row',
  },
  fullWidth: {
    width: '100%',
  },
  disabled: {
    opacity: 0.5,
  },
  text: {
    fontFamily: 'Outfit_600SemiBold',
    textAlign: 'center',
  },
})
