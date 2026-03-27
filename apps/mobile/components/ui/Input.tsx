import { useState } from 'react'
import { View, Text, TextInput, StyleSheet, TextInputProps, ViewStyle } from 'react-native'
import { Colors } from '@/constants/colors'

interface InputProps extends TextInputProps {
  label?: string
  error?: string
  helper?: string
  required?: boolean
  containerStyle?: ViewStyle
}

export default function Input({
  label,
  error,
  helper,
  required,
  containerStyle,
  ...props
}: InputProps) {
  const [focused, setFocused] = useState(false)

  return (
    <View style={[styles.container, containerStyle]}>
      {label && (
        <Text style={styles.label}>
          {label}
          {required && <Text style={styles.required}> *</Text>}
        </Text>
      )}
      <TextInput
        style={[
          styles.input,
          focused && styles.inputFocused,
          error && styles.inputError,
          props.multiline && styles.multiline,
        ]}
        placeholderTextColor={Colors.gray[400]}
        onFocus={(e) => {
          setFocused(true)
          props.onFocus?.(e)
        }}
        onBlur={(e) => {
          setFocused(false)
          props.onBlur?.(e)
        }}
        {...props}
      />
      {error && <Text style={styles.errorText}>{error}</Text>}
      {!error && helper && <Text style={styles.helperText}>{helper}</Text>}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    gap: 6,
  },
  label: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[700],
  },
  required: {
    color: Colors.error,
  },
  input: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[900],
    backgroundColor: Colors.white,
    borderWidth: 1,
    borderColor: Colors.gray[300],
    borderRadius: 12,
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  inputFocused: {
    borderColor: Colors.primary.DEFAULT,
    borderWidth: 2,
  },
  inputError: {
    borderColor: Colors.error,
    borderWidth: 2,
  },
  multiline: {
    minHeight: 100,
    textAlignVertical: 'top',
  },
  errorText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 12,
    color: Colors.error,
  },
  helperText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 12,
    color: Colors.gray[500],
  },
})
