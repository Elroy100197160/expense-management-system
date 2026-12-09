import { describe, it, expect, vi, beforeEach } from 'vitest';
import { mount } from '@vue/test-utils';
import ExpenseSearch from '../ExpenseSearch.vue';

describe('ExpenseSearch Component', () => {
    beforeEach(() => {
        window.history.replaceState({}, '', '/expenses');
    });

    it('renders the search input', () => {
        const wrapper = mount(ExpenseSearch);

        expect(wrapper.find('input').exists()).toBe(true);
        expect(wrapper.find('input').attributes('placeholder'))
            .toBe('Search expenses...');
    });

    it('renders expense type options', () => {
        const wrapper = mount(ExpenseSearch);

        const options = wrapper.findAll('select option');

        expect(options).toHaveLength(4);
        expect(options[1].text()).toBe('Travel');
        expect(options[2].text()).toBe('Food');
        expect(options[3].text()).toBe('Other');
    });

    it('navigates using the search keyword', async () => {
        const assignMock = vi.fn();
        vi.stubGlobal('location', {
            search: '',
            assign: assignMock
        });

        const wrapper = mount(ExpenseSearch);

        await wrapper.find('input').setValue('  Lunch  ');
        await wrapper.find('form').trigger('submit');

        expect(assignMock).toHaveBeenCalledWith(
            '/expenses?search=Lunch'
        );

        vi.unstubAllGlobals();
    });

    it('filters expenses by type', async () => {
        const assignMock = vi.fn();
        vi.stubGlobal('location', {
            search: '',
            assign: assignMock
        });

        const wrapper = mount(ExpenseSearch);

        await wrapper.find('select').setValue('Food');
        await wrapper.find('form').trigger('submit');

        expect(assignMock).toHaveBeenCalledWith(
            '/expenses?expense_type=Food'
        );

        vi.unstubAllGlobals();
    });

    it('navigates to the expenses page when Clear is clicked', async () => {
        const assignMock = vi.fn();
        vi.stubGlobal('location', {
            search: '',
            assign: assignMock
        });

        const wrapper = mount(ExpenseSearch);

        expect(wrapper.find('.clear-button').attributes('href'))
            .toBe('/expenses');
    });
});
