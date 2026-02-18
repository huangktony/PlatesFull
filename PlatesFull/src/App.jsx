import { Routes, Route } from 'react-router-dom'
import Layout from './components/Layout'
import Home from './pages/Home'
import OurChefs from './pages/OurChefs'
import ChefProfile from './pages/ChefProfile'
import OurMenus from './pages/OurMenus'
import MenuDetail from './pages/MenuDetail'
import Pricing from './pages/Pricing'
import Enquiry from './pages/Enquiry'
import Login from './pages/Login'
import SignUp from './pages/SignUp'
import ChefSignUp from './pages/ChefSignUp'
import FAQ from './pages/FAQ'
import GetQuote from './pages/GetQuote'
import './App.css'

export default function App() {
  return (
    <Routes>
      <Route path="/" element={<Layout />}>
        <Route index element={<Home />} />
        <Route path="chefs" element={<OurChefs />} />
        <Route path="chefs/:id" element={<ChefProfile />} />
        <Route path="menus" element={<OurMenus />} />
        <Route path="menus/:id" element={<MenuDetail />} />
        <Route path="pricing" element={<Pricing />} />
        <Route path="enquiry" element={<GetQuote />} />
        <Route path="get-quote" element={<GetQuote />} />
        <Route path="faq" element={<FAQ />} />
        <Route path="login" element={<Login />} />
        <Route path="signup" element={<SignUp />} />
        <Route path="chef-signup" element={<ChefSignUp />} />
      </Route>
    </Routes>
  )
}
