import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import App from './calculator.tsx'
import { ShowDataProvider } from './context/showData.tsx'

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <ShowDataProvider>
        <App />

    </ShowDataProvider>
  </StrictMode>,
)
