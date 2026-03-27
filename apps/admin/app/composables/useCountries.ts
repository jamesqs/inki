// composables/useCountries.ts

import { ref, computed } from 'vue'

export interface Country {
  code: string
  name: string
  emoji?: string
  phone?: string
  currency?: string
}

export function useCountries() {
  const countries = ref<Country[]>([
    { code: 'AF', name: 'Afghanistan', emoji: '🇦🇫', phone: '93', currency: 'AFN' },
    { code: 'AL', name: 'Albania', emoji: '🇦🇱', phone: '355', currency: 'ALL' },
    { code: 'DZ', name: 'Algeria', emoji: '🇩🇿', phone: '213', currency: 'DZD' },
    { code: 'AD', name: 'Andorra', emoji: '🇦🇩', phone: '376', currency: 'EUR' },
    { code: 'AO', name: 'Angola', emoji: '🇦🇴', phone: '244', currency: 'AOA' },
    { code: 'AG', name: 'Antigua and Barbuda', emoji: '🇦🇬', phone: '1268', currency: 'XCD' },
    { code: 'AR', name: 'Argentina', emoji: '🇦🇷', phone: '54', currency: 'ARS' },
    { code: 'AM', name: 'Armenia', emoji: '🇦🇲', phone: '374', currency: 'AMD' },
    { code: 'AU', name: 'Australia', emoji: '🇦🇺', phone: '61', currency: 'AUD' },
    { code: 'AT', name: 'Austria', emoji: '🇦🇹', phone: '43', currency: 'EUR' },
    { code: 'AZ', name: 'Azerbaijan', emoji: '🇦🇿', phone: '994', currency: 'AZN' },
    { code: 'BS', name: 'Bahamas', emoji: '🇧🇸', phone: '1242', currency: 'BSD' },
    { code: 'BH', name: 'Bahrain', emoji: '🇧🇭', phone: '973', currency: 'BHD' },
    { code: 'BD', name: 'Bangladesh', emoji: '🇧🇩', phone: '880', currency: 'BDT' },
    { code: 'BB', name: 'Barbados', emoji: '🇧🇧', phone: '1246', currency: 'BBD' },
    { code: 'BY', name: 'Belarus', emoji: '🇧🇾', phone: '375', currency: 'BYN' },
    { code: 'BE', name: 'Belgium', emoji: '🇧🇪', phone: '32', currency: 'EUR' },
    { code: 'BZ', name: 'Belize', emoji: '🇧🇿', phone: '501', currency: 'BZD' },
    { code: 'BJ', name: 'Benin', emoji: '🇧🇯', phone: '229', currency: 'XOF' },
    { code: 'BT', name: 'Bhutan', emoji: '🇧🇹', phone: '975', currency: 'BTN' },
    { code: 'BO', name: 'Bolivia', emoji: '🇧🇴', phone: '591', currency: 'BOB' },
    { code: 'BA', name: 'Bosnia and Herzegovina', emoji: '🇧🇦', phone: '387', currency: 'BAM' },
    { code: 'BW', name: 'Botswana', emoji: '🇧🇼', phone: '267', currency: 'BWP' },
    { code: 'BR', name: 'Brazil', emoji: '🇧🇷', phone: '55', currency: 'BRL' },
    { code: 'BN', name: 'Brunei', emoji: '🇧🇳', phone: '673', currency: 'BND' },
    { code: 'BG', name: 'Bulgaria', emoji: '🇧🇬', phone: '359', currency: 'BGN' },
    { code: 'BF', name: 'Burkina Faso', emoji: '🇧🇫', phone: '226', currency: 'XOF' },
    { code: 'BI', name: 'Burundi', emoji: '🇧🇮', phone: '257', currency: 'BIF' },
    { code: 'KH', name: 'Cambodia', emoji: '🇰🇭', phone: '855', currency: 'KHR' },
    { code: 'CM', name: 'Cameroon', emoji: '🇨🇲', phone: '237', currency: 'XAF' },
    { code: 'CA', name: 'Canada', emoji: '🇨🇦', phone: '1', currency: 'CAD' },
    { code: 'CV', name: 'Cape Verde', emoji: '🇨🇻', phone: '238', currency: 'CVE' },
    { code: 'CF', name: 'Central African Republic', emoji: '🇨🇫', phone: '236', currency: 'XAF' },
    { code: 'TD', name: 'Chad', emoji: '🇹🇩', phone: '235', currency: 'XAF' },
    { code: 'CL', name: 'Chile', emoji: '🇨🇱', phone: '56', currency: 'CLP' },
    { code: 'CN', name: 'China', emoji: '🇨🇳', phone: '86', currency: 'CNY' },
    { code: 'CO', name: 'Colombia', emoji: '🇨🇴', phone: '57', currency: 'COP' },
    { code: 'KM', name: 'Comoros', emoji: '🇰🇲', phone: '269', currency: 'KMF' },
    { code: 'CG', name: 'Congo', emoji: '🇨🇬', phone: '242', currency: 'XAF' },
    { code: 'CD', name: 'Democratic Republic of the Congo', emoji: '🇨🇩', phone: '243', currency: 'CDF' },
    { code: 'CR', name: 'Costa Rica', emoji: '🇨🇷', phone: '506', currency: 'CRC' },
    { code: 'CI', name: "Côte d'Ivoire", emoji: '🇨🇮', phone: '225', currency: 'XOF' },
    { code: 'HR', name: 'Croatia', emoji: '🇭🇷', phone: '385', currency: 'HRK' },
    { code: 'CU', name: 'Cuba', emoji: '🇨🇺', phone: '53', currency: 'CUP' },
    { code: 'CY', name: 'Cyprus', emoji: '🇨🇾', phone: '357', currency: 'EUR' },
    { code: 'CZ', name: 'Czech Republic', emoji: '🇨🇿', phone: '420', currency: 'CZK' },
    { code: 'DK', name: 'Denmark', emoji: '🇩🇰', phone: '45', currency: 'DKK' },
    { code: 'DJ', name: 'Djibouti', emoji: '🇩🇯', phone: '253', currency: 'DJF' },
    { code: 'DM', name: 'Dominica', emoji: '🇩🇲', phone: '1767', currency: 'XCD' },
    { code: 'DO', name: 'Dominican Republic', emoji: '🇩🇴', phone: '1809', currency: 'DOP' },
    { code: 'EC', name: 'Ecuador', emoji: '🇪🇨', phone: '593', currency: 'USD' },
    { code: 'EG', name: 'Egypt', emoji: '🇪🇬', phone: '20', currency: 'EGP' },
    { code: 'SV', name: 'El Salvador', emoji: '🇸🇻', phone: '503', currency: 'USD' },
    { code: 'GQ', name: 'Equatorial Guinea', emoji: '🇬🇶', phone: '240', currency: 'XAF' },
    { code: 'ER', name: 'Eritrea', emoji: '🇪🇷', phone: '291', currency: 'ERN' },
    { code: 'EE', name: 'Estonia', emoji: '🇪🇪', phone: '372', currency: 'EUR' },
    { code: 'ET', name: 'Ethiopia', emoji: '🇪🇹', phone: '251', currency: 'ETB' },
    { code: 'FJ', name: 'Fiji', emoji: '🇫🇯', phone: '679', currency: 'FJD' },
    { code: 'FI', name: 'Finland', emoji: '🇫🇮', phone: '358', currency: 'EUR' },
    { code: 'FR', name: 'France', emoji: '🇫🇷', phone: '33', currency: 'EUR' },
    { code: 'GA', name: 'Gabon', emoji: '🇬🇦', phone: '241', currency: 'XAF' },
    { code: 'GM', name: 'Gambia', emoji: '🇬🇲', phone: '220', currency: 'GMD' },
    { code: 'GE', name: 'Georgia', emoji: '🇬🇪', phone: '995', currency: 'GEL' },
    { code: 'DE', name: 'Germany', emoji: '🇩🇪', phone: '49', currency: 'EUR' },
    { code: 'GH', name: 'Ghana', emoji: '🇬🇭', phone: '233', currency: 'GHS' },
    { code: 'GR', name: 'Greece', emoji: '🇬🇷', phone: '30', currency: 'EUR' },
    { code: 'GD', name: 'Grenada', emoji: '🇬🇩', phone: '1473', currency: 'XCD' },
    { code: 'GT', name: 'Guatemala', emoji: '🇬🇹', phone: '502', currency: 'GTQ' },
    { code: 'GN', name: 'Guinea', emoji: '🇬🇳', phone: '224', currency: 'GNF' },
    { code: 'GW', name: 'Guinea-Bissau', emoji: '🇬🇼', phone: '245', currency: 'XOF' },
    { code: 'GY', name: 'Guyana', emoji: '🇬🇾', phone: '592', currency: 'GYD' },
    { code: 'HT', name: 'Haiti', emoji: '🇭🇹', phone: '509', currency: 'HTG' },
    { code: 'HN', name: 'Honduras', emoji: '🇭🇳', phone: '504', currency: 'HNL' },
    { code: 'HU', name: 'Hungary', emoji: '🇭🇺', phone: '36', currency: 'HUF' },
    { code: 'IS', name: 'Iceland', emoji: '🇮🇸', phone: '354', currency: 'ISK' },
    { code: 'IN', name: 'India', emoji: '🇮🇳', phone: '91', currency: 'INR' },
    { code: 'ID', name: 'Indonesia', emoji: '🇮🇩', phone: '62', currency: 'IDR' },
    { code: 'IR', name: 'Iran', emoji: '🇮🇷', phone: '98', currency: 'IRR' },
    { code: 'IQ', name: 'Iraq', emoji: '🇮🇶', phone: '964', currency: 'IQD' },
    { code: 'IE', name: 'Ireland', emoji: '🇮🇪', phone: '353', currency: 'EUR' },
    { code: 'IL', name: 'Israel', emoji: '🇮🇱', phone: '972', currency: 'ILS' },
    { code: 'IT', name: 'Italy', emoji: '🇮🇹', phone: '39', currency: 'EUR' },
    { code: 'JM', name: 'Jamaica', emoji: '🇯🇲', phone: '1876', currency: 'JMD' },
    { code: 'JP', name: 'Japan', emoji: '🇯🇵', phone: '81', currency: 'JPY' },
    { code: 'JO', name: 'Jordan', emoji: '🇯🇴', phone: '962', currency: 'JOD' },
    { code: 'KZ', name: 'Kazakhstan', emoji: '🇰🇿', phone: '7', currency: 'KZT' },
    { code: 'KE', name: 'Kenya', emoji: '🇰🇪', phone: '254', currency: 'KES' },
    { code: 'KI', name: 'Kiribati', emoji: '🇰🇮', phone: '686', currency: 'AUD' },
    { code: 'KP', name: 'North Korea', emoji: '🇰🇵', phone: '850', currency: 'KPW' },
    { code: 'KR', name: 'South Korea', emoji: '🇰🇷', phone: '82', currency: 'KRW' },
    { code: 'KW', name: 'Kuwait', emoji: '🇰🇼', phone: '965', currency: 'KWD' },
    { code: 'KG', name: 'Kyrgyzstan', emoji: '🇰🇬', phone: '996', currency: 'KGS' },
    { code: 'LA', name: 'Laos', emoji: '🇱🇦', phone: '856', currency: 'LAK' },
    { code: 'LV', name: 'Latvia', emoji: '🇱🇻', phone: '371', currency: 'EUR' },
    { code: 'LB', name: 'Lebanon', emoji: '🇱🇧', phone: '961', currency: 'LBP' },
    { code: 'LS', name: 'Lesotho', emoji: '🇱🇸', phone: '266', currency: 'LSL' },
    { code: 'LR', name: 'Liberia', emoji: '🇱🇷', phone: '231', currency: 'LRD' },
    { code: 'LY', name: 'Libya', emoji: '🇱🇾', phone: '218', currency: 'LYD' },
    { code: 'LI', name: 'Liechtenstein', emoji: '🇱🇮', phone: '423', currency: 'CHF' },
    { code: 'LT', name: 'Lithuania', emoji: '🇱🇹', phone: '370', currency: 'EUR' },
    { code: 'LU', name: 'Luxembourg', emoji: '🇱🇺', phone: '352', currency: 'EUR' },
    // And many more countries...
  ])

  // Get country by code
  const getCountryByCode = (code: string) => {
    return countries.value.find((country) => country.code === code.toUpperCase())
  }

  // Get country by name
  const getCountryByName = (name: string) => {
    return countries.value.find((country) => country.name.toLowerCase() === name.toLowerCase())
  }

  // Sort countries by name
  const sortedCountries = computed(() => {
    return [...countries.value].sort((a, b) => a.name.localeCompare(b.name))
  })

  // Search countries by name
  const searchCountries = (query: string) => {
    if (!query) return sortedCountries.value

    const searchTerm = query.toLowerCase()
    return sortedCountries.value.filter((country) => country.name.toLowerCase().includes(searchTerm))
  }

  return {
    countries: sortedCountries,
    getCountryByCode,
    getCountryByName,
    searchCountries,
  }
}
