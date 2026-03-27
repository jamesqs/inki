export default defineEventHandler(async (event) => {
  await requireAuth(event)

  // This endpoint returns the ElevenLabs Conversational AI tool definition
  // Visit this URL to get the JSON config for ElevenLabs dashboard
  // Example: https://yourdomain.com/api/voice/elevenlabs-tool-property-search

  // Copy the entire JSON response and paste it into ElevenLabs Tools section

  const config = useRuntimeConfig()
  const baseUrl = config.public.siteUrl || 'https://inki.hu'

  return {
    type: 'webhook',
    name: 'search_properties',
    description: 'Ingatlanok keresése a felhasználó által megadott paraméterek alapján',
    api_schema: {
      url: `${baseUrl}/api/voice/elevenlabs-search-properties`,
      method: 'POST',
      path_params_schema: [],
      query_params_schema: [],
      request_body_schema: {
        id: 'body',
        type: 'object',
        description: 'Keresési paraméterek az ingatlanok szűréséhez',
        required: false,
        properties: [
          {
            id: 'location',
            type: 'string',
            description:
              "Az ingatlan helyszíne (város, kerület, utca). Például: 'Budapest', 'Budapest XIII', 'Debrecen'",
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'type',
            type: 'string',
            description: 'Az ingatlan típusa',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: ['apartment', 'house', 'land', 'office', 'commercial'],
          },
          {
            id: 'sellingType',
            type: 'string',
            description: 'Értékesítés típusa: eladó vagy kiadó',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: ['sale', 'rent'],
          },
          {
            id: 'minPrice',
            type: 'number',
            description: 'Minimum ár forintban (Ft)',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'maxPrice',
            type: 'number',
            description: 'Maximum ár forintban (Ft)',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'bedrooms',
            type: 'number',
            description: 'Minimum hálószobák száma',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'bathrooms',
            type: 'number',
            description: 'Minimum fürdőszobák száma',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'minArea',
            type: 'number',
            description: 'Minimum alapterület négyzetméterben (m²)',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'maxArea',
            type: 'number',
            description: 'Maximum alapterület négyzetméterben (m²)',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: null,
          },
          {
            id: 'sortBy',
            type: 'string',
            description: 'Rendezési szempont',
            dynamic_variable: '',
            constant_value: '',
            value_type: 'llm_prompt',
            required: false,
            enum: ['newest', 'price-low', 'price-high', 'area-large', 'area-small'],
          },
          {
            id: 'limit',
            type: 'number',
            description: '',
            dynamic_variable: '',
            constant_value: '5',
            value_type: 'constant',
            required: false,
            enum: null,
          },
        ],
        dynamic_variable: '',
        constant_value: '',
        value_type: 'llm_prompt',
      },
      request_headers: [
        {
          name: 'Content-Type',
          value: 'application/json',
          type: 'value',
        },
      ],
      auth_connection: null,
    },
    response_timeout_secs: 20,
    dynamic_variables: {
      dynamic_variable_placeholders: {},
    },
    assignments: [],
    disable_interruptions: false,
    force_pre_tool_speech: 'auto',
    tool_call_sound: null,
    tool_call_sound_behavior: 'auto',
    execution_mode: 'immediate',
  }
})
