
import Buttons from './components/buttons'
import Show from './components/show'
import './style/main.css'


function App() {

  return (
    <>
      <div className='calculator'>
        <Show />
        <Buttons></Buttons>
      </div>
    </>
  )
}

export default App
