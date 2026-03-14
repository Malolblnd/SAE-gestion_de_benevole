import ThemeSwitcher from "../components/ui/ThemeSwitcher/ThemeSwitcher";
import Background from "../components/Background/Background.jsx";

export default {
    title: 'UI/ThemeSwitcher',
    component: ThemeSwitcher,
    parameters: {
        layout: 'centered',
    },
    tags: ['autodocs'],
};

const ThemeSwitcherRender = () => {
    return <Background>
        <ThemeSwitcher />
    </Background>
};

export const Default = () => <ThemeSwitcherRender />;

