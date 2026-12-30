<?php
// Macincode tech stack. Typical choices; we adapt to your environment, policy and existing cloud.
// Each item: [name, optional Font Awesome brand icon class, optional note]
return [
 ['name'=>'AI models','icon'=>'fa-brain','blurb'=>'Chosen per task for quality, latency, cost and data policy.','items'=>[['Claude (Anthropic)'],['GPT models (OpenAI)'],['Gemini (Google)'],['Open-weight models (Llama, Mistral, Qwen)','','For private and on-prem deployments']]],
 ['name'=>'Agents and orchestration','icon'=>'fa-robot','blurb'=>'Multi-step, tool-using systems with guardrails and human review.','items'=>[['LangGraph'],['LangChain'],['Vercel AI SDK'],['Model Context Protocol (MCP)']]],
 ['name'=>'Evaluation','icon'=>'fa-magnifying-glass-chart','blurb'=>'Every AI system ships with a measurable test harness.','items'=>[['RAGAS'],['DeepEval'],['Fairlearn'],['Golden test sets built from your data']]],
 ['name'=>'Backend','icon'=>'fa-server','blurb'=>'APIs and services built for reliability and testing.','items'=>[['Python','fa-python'],['FastAPI'],['Pydantic'],['Node.js','fa-node-js']]],
 ['name'=>'Frontend','icon'=>'fa-display','blurb'=>'Fast, accessible interfaces for products and dashboards.','items'=>[['React','fa-react'],['Next.js'],['TypeScript'],['Streaming chat and agent UIs']]],
 ['name'=>'Data and retrieval','icon'=>'fa-database','blurb'=>'Operational stores, vector search and analytics.','items'=>[['PostgreSQL'],['pgvector'],['Redis'],['Pinecone'],['Supabase'],['Snowflake'],['Apache Cassandra']]],
 ['name'=>'Cloud and AI platforms','icon'=>'fa-cloud','blurb'=>'Deployed in your account, in your region.','items'=>[['AWS (Bedrock)','fa-aws'],['Google Cloud (Vertex AI)','fa-google'],['Microsoft Azure (Azure OpenAI)','fa-microsoft']]],
 ['name'=>'Enterprise platforms','icon'=>'fa-sitemap','blurb'=>'Integrations with the systems your business already runs.','items'=>[['Salesforce','fa-salesforce'],['SAP'],['ServiceNow'],['Snowflake']]],
 ['name'=>'Engineering practice','icon'=>'fa-code-branch','blurb'=>'Quality and delivery discipline on every project.','items'=>[['Git and code review','fa-github'],['CI/CD pipelines'],['Docker','fa-docker'],['Automated testing'],['Claude Code and Cursor (where your policy allows)']]],
];
