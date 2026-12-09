import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Link } from '@inertiajs/react';
import { useState } from 'react';

import { FaBars, FaX } from 'react-icons/fa6';

import { useIsMobile } from '@/hooks/use-mobile';
import { useIsTablet } from '@/hooks/use-tablet';

interface ProfileMainMenuProps {
    setIsLoggingOutDialog: (isOpen: boolean) => void;
}

export function ProfileParentsMainMenu({ setIsLoggingOutDialog }: ProfileMainMenuProps) {
    const [isMenuOpen, setIsMenuOpen] = useState<boolean>(false);

    const isMobile = useIsMobile();
    const isTablet = useIsTablet();

    const handleMobileMenuToggle = () => {
        setIsMenuOpen(!isMenuOpen);
    };

    const MobileMenuClasses = isMenuOpen ? '-right-0' : 'right-[-100%]';

    const MenuOverlayClasses = isMenuOpen ? 'opacity-25' : 'opacity-0 pointer-events-none';

    return (
        <>
            {isMobile || isTablet ? (
                <>
                    <div onClick={handleMobileMenuToggle}>
                        <FaBars className="cursor-pointer text-white hover:underline" size={24} />
                    </div>
                    <div
                        className={`overlay inset fixed top-0 bottom-0 left-0 z-0 h-full w-full bg-blue-500 ${MenuOverlayClasses} transition-opacity duration-300 ease-in-out`}
                    ></div>
                    <div
                        className={`fixed top-0 py-2 ${isMobile ? 'w-full px-4' : 'w-8/12 px-16'} bg-opacity-50 transition-right z-50 h-full bg-blue-800 duration-300 ease-in-out ${MobileMenuClasses}`}
                        onClick={() => setIsMenuOpen(false)}
                    >
                        <div className="flex flex-col items-end p-4">
                            <button className="cursor-pointer text-white hover:underline" onClick={handleMobileMenuToggle}>
                                <FaX size={24} />
                            </button>
                        </div>
                        <nav className="mobile-nav-list p-8">
                            <ul className="space-y-4">
                                <li className="border-b-2 border-white pb-2">
                                    <Link href={route('profile.home')} className="text-2xl text-white hover:underline">
                                        {route().current('profile.home') ? 'Hjem' : 'Gå tilbage'}
                                    </Link>
                                </li>
                                <li className="border-b-2 border-white pb-2">
                                    <Link href={route('profile.todos')} className="text-2xl text-white hover:underline">
                                        {route().current('profile.todos') ? 'Opgaver' : 'Gå til Opgaver'}
                                    </Link>
                                </li>
                                <li className="border-b-2 border-white pb-2">
                                    <Link href={route('profile.assignments.index')} className="text-2xl text-white hover:underline">
                                        Familieopgaver
                                    </Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </>
            ) : (
                <>
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <button className="text-white hover:underline">Menu</button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent className="rounded-5 w-48 border-0 bg-blue-700 p-4 text-white">
                            <DropdownMenuItem className="focus:bg-transparent">
                                <Link href={route('profile.home')} className="text-lg">
                                    {route().current('profile.home') ? 'Hjem' : 'Gå tilbage'}
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem className="focus:bg-transparent">
                                <Link href={route('profile.todos')} className="text-lg">
                                    {route().current('profile.todos') ? 'Opgaver' : 'Gå til Opgaver'}
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem className="focus:bg-transparent">
                                <Link href={route('profile.assignments.index')} className="text-lg">
                                    Familieopgaver
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem className="focus:bg-transparent" onClick={() => setIsLoggingOutDialog(true)}>
                                <span className="text-lg">Log ud</span>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </>
            )}
        </>
    );
}
