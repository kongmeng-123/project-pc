
import { useShowData } from '../context/showData'
import '../style/show.css'


function Show() {
    const {showData, setShowData} = useShowData()
    // let value1 = useContext(Result)
    
    return (
        <input type="text" id='show' value={showData}/>
        
    )
}
export default Show