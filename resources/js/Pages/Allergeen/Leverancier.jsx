import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Leverancier({
    auth,
    product,
    leverancier,
    hasContact,
    geenAdresMelding,
    selectedAllergeenId,
}) {
    const backUrl = selectedAllergeenId
        ? `/overzicht-allergenen?allergeenId=${selectedAllergeenId}`
        : '/overzicht-allergenen';

    const content = (
        <div className="py-8">
            <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                {/* Header volgens Wireframe-03 & Wireframe-04 */}
                <div className="mb-6 border-b border-gray-200 pb-4 dark:border-zinc-800">
                    <div className="flex items-center gap-2">
                        <span className="rounded bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                            Jamin Manager - Opdracht 4
                        </span>
                    </div>
                    <h1 className="mt-2 text-3xl font-bold tracking-tight text-gray-900 underline decoration-emerald-500 decoration-4 underline-offset-8 dark:text-zinc-100">
                        Overzicht Leverancier gegevens
                    </h1>
                    <p className="mt-2 text-sm text-gray-600 dark:text-zinc-400">
                        Leveranciers- en contactgegevens voor product:{' '}
                        <span
                            id="leverancier-product-naam"
                            className="font-semibold text-gray-900 dark:text-zinc-100"
                        >
                            {product.naam}
                        </span>
                    </p>
                </div>

                {/* Tabel volgens Wireframe-03 (met adres) en Wireframe-04 (zonder adres) */}
                <div className="overflow-hidden rounded-lg border border-gray-300 bg-white shadow dark:border-zinc-700 dark:bg-zinc-900">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-gray-300 text-left dark:divide-zinc-700">
                            <thead className="bg-gray-100 dark:bg-zinc-800">
                                <tr>
                                    <th
                                        scope="col"
                                        className="py-3.5 pl-6 pr-3 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Naam Leverancier
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Contactpersoon
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Mobiel
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Stad
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Straat
                                    </th>
                                    <th
                                        scope="col"
                                        className="py-3.5 pl-3 pr-6 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Huisnummer
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                                <tr id={`leverancier-info-row-${leverancier.id}`}>
                                    <td
                                        id="leverancier-naam"
                                        className="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-semibold text-gray-900 dark:text-zinc-100"
                                    >
                                        {leverancier.naam}
                                    </td>
                                    <td
                                        id="leverancier-contactpersoon"
                                        className="whitespace-nowrap px-3 py-4 text-sm text-gray-700 dark:text-zinc-300"
                                    >
                                        {leverancier.contactpersoon}
                                    </td>
                                    <td
                                        id="leverancier-mobiel"
                                        className="whitespace-nowrap px-3 py-4 font-mono text-sm text-gray-800 dark:text-zinc-200"
                                    >
                                        {leverancier.mobiel}
                                    </td>

                                    {hasContact ? (
                                        <>
                                            <td
                                                id="leverancier-stad"
                                                className="whitespace-nowrap px-3 py-4 text-sm text-gray-700 dark:text-zinc-300"
                                            >
                                                {leverancier.stad}
                                            </td>
                                            <td
                                                id="leverancier-straat"
                                                className="whitespace-nowrap px-3 py-4 text-sm text-gray-700 dark:text-zinc-300"
                                            >
                                                {leverancier.straat}
                                            </td>
                                            <td
                                                id="leverancier-huisnummer"
                                                className="whitespace-nowrap py-4 pl-3 pr-6 text-sm text-gray-700 dark:text-zinc-300"
                                            >
                                                {leverancier.huisnummer}
                                            </td>
                                        </>
                                    ) : (
                                        /* Scenario 03 - Wireframe-04: Geen adresgegevens bekend */
                                        <td
                                            colSpan="3"
                                            id="geen-adresgegevens-melding"
                                            className="bg-amber-50/70 px-4 py-4 text-center text-sm font-semibold text-amber-900 dark:bg-amber-950/40 dark:text-amber-200"
                                        >
                                            {geenAdresMelding || 'Er zijn geen adresgegevens bekent'}
                                        </td>
                                    )}
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Navigatieknoppen */}
                <div className="mt-6 flex justify-end gap-3">
                    <Link
                        href={backUrl}
                        id="btn-terug"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                    >
                        Terug
                    </Link>
                    <Link
                        href="/dashboard"
                        id="btn-home"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                    >
                        Home
                    </Link>
                </div>
            </div>
        </div>
    );

    return (
        <>
            <Head title="Overzicht Leverancier gegevens" />
            <AuthenticatedLayout
                header={
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-zinc-100">
                        Overzicht Leverancier gegevens
                    </h2>
                }
            >
                {content}
            </AuthenticatedLayout>
        </>
    );
}
