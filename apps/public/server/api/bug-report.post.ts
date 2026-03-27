import { defineEventHandler, readBody, createError } from 'h3'

export default defineEventHandler(async (event) => {
  const body = await readBody(event)
  const config = useRuntimeConfig()

  const { title, description, email, url, userAgent } = body

  if (!title || !description) {
    throw createError({
      statusCode: 400,
      message: 'A cím és a leírás megadása kötelező',
    })
  }

  const jiraBaseUrl = process.env.JIRA_BASE_URL
  const jiraEmail = process.env.JIRA_EMAIL
  const jiraApiToken = process.env.JIRA_API_TOKEN
  const jiraProjectKey = process.env.JIRA_PROJECT_KEY

  // If Jira is configured, use Jira
  if (jiraBaseUrl && jiraEmail && jiraApiToken && jiraProjectKey) {
    return await createJiraIssue({
      title,
      description,
      email,
      url,
      userAgent,
      jiraBaseUrl,
      jiraEmail,
      jiraApiToken,
      jiraProjectKey,
    })
  }

  // Fallback: Send via Laravel API (email)
  try {
    const apiUrl = config.public?.apiUrl || process.env.NUXT_PUBLIC_API_URL || 'http://localhost:8000/api'

    const response = await fetch(`${apiUrl}/public/v1/bug-report`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        title,
        description,
        reporter_email: email,
        url,
        user_agent: userAgent,
      }),
    })

    if (!response.ok) {
      throw createError({
        statusCode: response.status,
        message: 'Nem sikerült elküldeni a hibajelentést',
      })
    }

    const result: { message?: string } = await response.json()
    return {
      success: true,
      message: result.message || 'Hibajelentés sikeresen elküldve',
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }
    throw createError({
      statusCode: 500,
      message: 'Hiba történt a hibajelentés küldése közben',
    })
  }
})

async function createJiraIssue({
  title,
  description,
  email,
  url,
  userAgent,
  jiraBaseUrl,
  jiraEmail,
  jiraApiToken,
  jiraProjectKey,
}: {
  title: string
  description: string
  email?: string
  url?: string
  userAgent?: string
  jiraBaseUrl: string
  jiraEmail: string
  jiraApiToken: string
  jiraProjectKey: string
}) {
  const auth = Buffer.from(`${jiraEmail}:${jiraApiToken}`).toString('base64')

  const jiraDescription = {
    type: 'doc',
    version: 1,
    content: [
      {
        type: 'paragraph',
        content: [
          {
            type: 'text',
            text: description,
          },
        ],
      },
      {
        type: 'rule',
      },
      {
        type: 'heading',
        attrs: { level: 3 },
        content: [
          {
            type: 'text',
            text: 'Technikai információk',
          },
        ],
      },
      {
        type: 'bulletList',
        content: [
          {
            type: 'listItem',
            content: [
              {
                type: 'paragraph',
                content: [
                  {
                    type: 'text',
                    text: `Email: ${email || 'Nincs megadva'}`,
                  },
                ],
              },
            ],
          },
          {
            type: 'listItem',
            content: [
              {
                type: 'paragraph',
                content: [
                  {
                    type: 'text',
                    text: `URL: ${url || 'Nincs megadva'}`,
                  },
                ],
              },
            ],
          },
          {
            type: 'listItem',
            content: [
              {
                type: 'paragraph',
                content: [
                  {
                    type: 'text',
                    text: `Böngésző: ${userAgent || 'Nincs megadva'}`,
                  },
                ],
              },
            ],
          },
        ],
      },
    ],
  }

  const issueData = {
    fields: {
      project: {
        key: jiraProjectKey,
      },
      summary: `[User Report] ${title}`,
      description: jiraDescription,
      issuetype: {
        name: 'Bug',
      },
      labels: ['user-reported', 'inki-frontend'],
    },
  }

  try {
    const response = await fetch(`${jiraBaseUrl}/rest/api/3/issue`, {
      method: 'POST',
      headers: {
        Authorization: `Basic ${auth}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(issueData),
    })

    if (!response.ok) {
      throw createError({
        statusCode: response.status,
        message: 'Nem sikerült létrehozni a hibajegyet',
      })
    }

    const result: { key?: string } = await response.json()

    return {
      success: true,
      issueKey: result.key,
      issueUrl: `${jiraBaseUrl}/browse/${result.key}`,
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }
    throw createError({
      statusCode: 500,
      message: 'Hiba történt a hibajegy létrehozása közben',
    })
  }
}
